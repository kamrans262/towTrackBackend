<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SignExplanation;
use App\Models\ParkingSignFeedback;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ParkingSignExplainerController extends Controller
{
    /**
     * Explain parking sign using AI
     * POST /api/parking-signs/explain
     */
    public function explain(Request $request)
    {
        try {
            $validated = $request->validate([
                'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
                'question' => 'nullable|string|max:1000',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => Arr::flatten($e->errors()),
            ], 422);
        }

        if (empty($validated['image']) && empty($validated['question'])) {
            return response()->json([
                'status'  => false,
                'message' => 'Please provide either an image or a question',
            ], 422);
        }

        // Process the photo in memory only. Re-encoding also strips EXIF location metadata.
        $imagePath = null;
        $imageBase64 = null;
        $imageMime = null;

        if ($request->hasFile('image')) {
            $bytes = file_get_contents($request->file('image')->getRealPath());
            if ($bytes === false || !function_exists('imagecreatefromstring')) {
                return response()->json([
                    'status' => false,
                    'message' => 'Secure photo processing is unavailable right now. Please try again later.',
                ], 503);
            }

            $decoded = @imagecreatefromstring($bytes);
            if (!$decoded) {
                return response()->json([
                    'status' => false,
                    'message' => 'The sign photo could not be processed. Please retake it and try again.',
                ], 422);
            }

            ob_start();
            imagejpeg($decoded, null, 88);
            $safeBytes = ob_get_clean();
            imagedestroy($decoded);

            if (!$safeBytes) {
                return response()->json([
                    'status' => false,
                    'message' => 'The sign photo could not be secured for processing.',
                ], 503);
            }

            $imageBase64 = base64_encode($safeBytes);
            $imageMime = 'image/jpeg';
        }

        $explanation = $this->getAIExplanation($validated['question'] ?? null, $imageBase64, $imageMime);

        // Temporarily add:
        // if (!$explanation || !is_string($explanation) || str_contains($explanation, '"error"')) {
        //     return response()->json([
        //         'status'     => false,
        //         'message'    => 'AI Error',
        //         'debug'      => $explanation,
        //         'mime_sent'  => $imageMime,
        //         'base64_len' => strlen($imageBase64 ?? ''),
        //     ], 500);
        // }

        if (!$explanation) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to generate explanation. Please try again.',
            ], 500);
        }

        $signExplanation = SignExplanation::create([
            'user_id'    => auth()->id(),
            'image_path' => $imagePath,
            'question'   => $validated['question'] ?? 'Image uploaded for explanation',
            'explanation' => $explanation,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Explanation generated successfully',
            'data'    => [
                'id'          => $signExplanation->id,
                'explanation' => $explanation,
                'disclaimer'  => 'Advice provided by AI and not guaranteed for accuracy. Please verify local rules.',
                'image_path'  => $imagePath,
                'created_at'  => $signExplanation->created_at,
            ],
        ]);
    }

    /**
     * Cautious parking check from one or more nearby sign photos.
     * Photos are processed in memory and are not saved.
     * POST /api/parking-signs/check
     */
    public function check(Request $request)
    {
        $validated = $request->validate([
            'images' => 'required|array|min:1|max:3',
            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'city' => 'required|string|max:160',
            'observed_at' => 'required|string|max:80',
            'stay_minutes' => 'nullable|integer|min:1|max:10080',
            'question' => 'nullable|string|max:500',
        ]);

        $limitKey = 'parking-check:' . auth()->id() . ':' . now()->toDateString();
        if (RateLimiter::tooManyAttempts($limitKey, max(1, (int) config('services.parking_signs.daily_limit', config('services.groq.parking_daily_limit', 10))))) {
            return response()->json([
                'status' => false,
                'message' => 'You have reached today’s parking scan limit. Please try again tomorrow.',
            ], 429);
        }
        RateLimiter::hit($limitKey, now()->diffInSeconds(now()->endOfDay()));

        $aiConfig = $this->parkingAiConfig();
        if (!$aiConfig) {
            Log::error('Parking sign AI provider or API key is not configured');
            return response()->json([
                'status' => false,
                'message' => 'Parking check is temporarily unavailable.',
            ], 503);
        }

        $content = [[
            'type' => 'text',
            'text' => 'Evaluate parking safety using all the provided sign photos and context. '
                . 'Context: city=' . $validated['city']
                . '; local date/time=' . $validated['observed_at']
                . '; planned stay minutes=' . ($validated['stay_minutes'] ?? 'not provided') . '. '
                . 'Follow-up question=' . ($validated['question'] ?? 'none') . '. '
                . 'Return ONLY valid JSON with keys verdict (likely_ok|likely_restricted|unclear), '
                . 'right_now (plain language), valid_until (string or null), confidence (low|medium|high), '
                . 'signs (array of objects with text, meaning, arrow; use null where unknown), '
                . 'reason (brief). Never infer unreadable text. If signs conflict, are incomplete, '
                . 'or the applicable rules cannot be determined, verdict must be unclear. '
                . 'Only choose likely_ok if every visible applicable rule clearly permits parking '
                . 'for the full planned stay. Treat uncertain cases as unclear.',
        ]];

        foreach ($validated['images'] as $image) {
            $bytes = file_get_contents($image->getRealPath());
            if ($bytes === false || !function_exists('imagecreatefromstring')) {
                return response()->json([
                    'status' => false,
                    'message' => 'Secure photo processing is unavailable right now. Please try again later.',
                ], 503);
            }

            // Re-encode in memory to remove EXIF location and other metadata before AI processing.
            $decoded = @imagecreatefromstring($bytes);
            if (!$decoded) {
                return response()->json([
                    'status' => false,
                    'message' => 'A sign photo could not be processed. Please retake it and try again.',
                ], 422);
            }
            ob_start();
            imagejpeg($decoded, null, 88);
            $safeBytes = ob_get_clean();
            imagedestroy($decoded);

            if (!$safeBytes) {
                return response()->json([
                    'status' => false,
                    'message' => 'A sign photo could not be secured for processing.',
                ], 503);
            }

            $content[] = [
                'type' => 'image_url',
                'image_url' => [
                    'url' => 'data:image/jpeg;base64,' . base64_encode($safeBytes),
                ],
            ];
        }

        $requestId = (string) Str::uuid();

        try {
            $response = $this->requestParkingAi([
                [
                    'role' => 'system',
                    'content' => 'You cautiously interpret parking signs. A wrong permission could cause a tow. '
                        . 'Use only evidence visible in the photos and supplied time/location context. '
                        . 'Never guess missing or blurry text. Return JSON only.',
                ],
                ['role' => 'user', 'content' => $content],
            ], 900, 0.1);

            if (!$response->successful()) {
                Log::error('Parking sign AI check failed: ' . $response->body());
                return response()->json([
                    'status' => false,
                    'message' => 'Could not check these signs right now. Please try again.',
                ], 502);
            }

            $raw = trim((string) ($this->parkingAiResponseText($response) ?? ''));
            $raw = preg_replace('/^\x60{3}(?:json)?\s*|\s*\x60{3}$/i', '', $raw);
            $result = json_decode($raw, true);

            if (!is_array($result)) {
                return response()->json([
                    'status' => true,
                    'request_id' => $requestId,
                    'data' => [
                        'verdict' => 'unclear',
                        'right_now' => 'I could not read and confirm all applicable rules. Please check every nearby sign or retake the photos.',
                        'valid_until' => null,
                        'confidence' => 'low',
                        'signs' => [],
                        'reason' => 'The sign analysis could not be confirmed.',
                    ],
                ]);
            }

            $allowed = ['likely_ok', 'likely_restricted', 'unclear'];
            $verdict = in_array($result['verdict'] ?? null, $allowed, true)
                ? $result['verdict']
                : 'unclear';
            $confidence = in_array($result['confidence'] ?? null, ['low', 'medium', 'high'], true)
                ? $result['confidence']
                : 'low';
            if ($confidence !== 'high' && $verdict === 'likely_ok') {
                $verdict = 'unclear';
            }

            return response()->json([
                'status' => true,
                'request_id' => $requestId,
                'data' => [
                    'verdict' => $verdict,
                    'right_now' => is_string($result['right_now'] ?? null)
                        ? $result['right_now']
                        : 'Please check all nearby signs before parking.',
                    'valid_until' => is_string($result['valid_until'] ?? null)
                        ? $result['valid_until']
                        : null,
                    'confidence' => $confidence,
                    'signs' => is_array($result['signs'] ?? null) ? $result['signs'] : [],
                    'reason' => is_string($result['reason'] ?? null) ? $result['reason'] : '',
                    'disclaimer' => 'TowTrackWhiz helps explain parking signs. It is not a legal guarantee. Always check all nearby signs, curb markings, and posted notices.',
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('Parking sign check exception: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Could not check these signs right now. Please try again.',
            ], 502);
        }
    }

    /**
     * Store or update a user's thumbs-up/down feedback for one parking check.
     * POST /api/parking-signs/feedback
     */
    public function feedback(Request $request)
    {
        $data = $request->validate([
            'request_id' => 'required|uuid',
            'feedback' => 'required|integer|in:-1,1',
            'verdict' => 'nullable|string|in:likely_ok,likely_restricted,unclear',
        ]);

        ParkingSignFeedback::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'request_id' => $data['request_id'],
            ],
            [
                'feedback' => $data['feedback'],
                'verdict' => $data['verdict'] ?? null,
            ],
        );

        return response()->json([
            'status' => true,
            'message' => 'Feedback saved.',
        ]);
    }

    /**
     * Get user's explanation history
     * GET /api/parking-signs/history
     */
    public function history(Request $request)
    {
        $limit = $request->input('limit', 20);

        $history = SignExplanation::userHistory(auth()->id())
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'question' => $item->question,
                    'explanation' => $item->explanation,
                    'image_path' => $item->image_path,
                    'created_at' => $item->created_at,
                ];
            });

        return response()->json([
            'status' => true,
            'message' => 'History retrieved successfully',
            'count' => $history->count(),
            'data' => $history,
        ]);
    }

    /**
     * Delete explanation from history
     * DELETE /api/parking-signs/history/{id}
     */
    public function deleteHistory($id)
    {
        $explanation = SignExplanation::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$explanation) {
            return response()->json([
                'status' => false,
                'message' => 'Explanation not found',
            ], 404);
        }

        $explanation->delete();

        return response()->json([
            'status' => true,
            'message' => 'Explanation deleted successfully',
        ]);
    }

    private function getAIExplanation($question = null, $imageBase64 = null, $mimeType = 'image/jpeg')
    {
        if (!$this->parkingAiConfig()) {
            Log::error('Parking sign AI provider or API key is not configured');
            return null;
        }

        try {
            $systemPrompt = "You are a helpful parking sign interpreter. Your job is to explain parking signs in plain English. "
                . "Always use cautious language like 'This sign typically means...' or 'Parking is usually restricted during...'. "
                . "Include time/day restrictions, directional arrows, and any special conditions. "
                . "Keep explanations clear, concise, and easy to understand. "
                . "Always remind users to check nearby signage for complete information.";

            $userText = $question ?? 'Please explain what this parking sign means in plain English.';

            if ($imageBase64) {
                $userContent = [
                    [
                        'type' => 'text',
                        'text' => $userText,
                    ],
                    [
                        'type'      => 'image_url',
                        'image_url' => [
                            'url' => "data:{$mimeType};base64,{$imageBase64}",
                        ],
                    ],
                ];
            } else {
                $userContent = $userText;
            }

            $response = $this->requestParkingAi([
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userContent],
            ], 500, 0.7);

            if ($response->successful()) {
                return $this->parkingAiResponseText($response);
            } else {
                Log::error('Parking sign AI error: ' . $response->body());
                return null;
                // return $response->body();
            }

        } catch (\Exception $e) {
            Log::error('Parking sign AI exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Resolve either Groq or OpenAI from server-side configuration.
     */
    private function parkingAiConfig(): ?array
    {
        $provider = strtolower((string) config('services.parking_signs.provider', 'groq'));

        if ($provider === 'openai') {
            $apiKey = config('services.openai.api_key');

            return $apiKey ? [
                'api_key' => $apiKey,
                'url' => 'https://api.openai.com/v1/responses',
                'api_type' => 'responses',
                'model' => config('services.parking_signs.model') ?: 'gpt-6.1-terra',
            ] : null;
        }

        if ($provider === 'groq') {
            $apiKey = config('services.groq.api_key');

            return $apiKey ? [
                'api_key' => $apiKey,
                'url' => 'https://api.groq.com/openai/v1/chat/completions',
                'model' => config('services.parking_signs.model') ?: 'qwen/qwen3.8-27b',
            ] : null;
        }

        return null;
    }

    private function requestParkingAi(array $messages, int $maxTokens, float $temperature)
    {
        $ai = $this->parkingAiConfig();
        if (!$ai) {
            return null;
        }

        if (($ai['api_type'] ?? null) === 'responses') {
            $input = [];
            foreach ($messages as $message) {
                $content = $message['content'] ?? '';
                $items = [];
                if (is_array($content)) {
                    foreach ($content as $item) {
                        if (($item['type'] ?? null) === 'text') {
                            $items[] = [
                                'type' => 'input_text',
                                'text' => (string) ($item['text'] ?? ''),
                            ];
                        } elseif (($item['type'] ?? null) === 'image_url') {
                            $url = $item['image_url']['url'] ?? null;
                            if (is_string($url)) {
                                $items[] = [
                                    'type' => 'input_image',
                                    'image_url' => $url,
                                ];
                            }
                        }
                    }
                } elseif (is_string($content)) {
                    $items[] = ['type' => 'input_text', 'text' => $content];
                }

                $input[] = [
                    'role' => $message['role'],
                    'content' => $items,
                ];
            }

            return Http::withToken($ai['api_key'])
                ->timeout(60)
                ->post($ai['url'], [
                    'model' => $ai['model'],
                    'input' => $input,
                    'max_output_tokens' => $maxTokens,
                ]);
        }

        return Http::withToken($ai['api_key'])
            ->timeout(60)
            ->post($ai['url'], [
                'model' => $ai['model'],
                'messages' => $messages,
                'max_tokens' => $maxTokens,
                'temperature' => $temperature,
            ]);
    }

    private function parkingAiResponseText($response): ?string
    {
        if (strtolower((string) config('services.parking_signs.provider', 'groq')) === 'openai') {
            $text = $response->json('output_text');
            if (is_string($text) && $text !== '') {
                return $text;
            }

            $output = $response->json('output', []);
            foreach (is_array($output) ? $output : [] as $item) {
                $contents = is_array($item['content'] ?? null) ? $item['content'] : [];
                foreach ($contents as $content) {
                    if (($content['type'] ?? null) === 'output_text' &&
                        is_string($content['text'] ?? null)) {
                        return $content['text'];
                    }
                }
            }

            return null;
        }

        $text = $response->json('choices.0.message.content');
        return is_string($text) ? $text : null;
    }

    /**
     * Alternative: Simple text-based explanation (fallback)
     */
    private function getSimpleExplanation($question)
    {
        // This is a fallback if AI fails
        return "I encountered an issue processing your request. Please try again or contact support.";
    }
}