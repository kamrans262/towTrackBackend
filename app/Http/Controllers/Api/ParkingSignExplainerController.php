<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SignExplanation;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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

        $imagePath   = null;
        $imageBase64 = null;
        $imageMime   = null;

        if ($request->hasFile('image')) {
            $imagePath = uploadFile($request->file('image'), 'parking-signs/');

            try {
                $realPath    = $request->file('image')->getRealPath();
                $imageBase64 = base64_encode(file_get_contents($realPath));
                $imageMime   = $request->file('image')->getMimeType();
            } catch (\Exception $e) {
                Log::error('Image base64 conversion failed: ' . $e->getMessage());
            }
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
        $apiKey = env('GROQ_API_KEY');

        if (!$apiKey) {
            Log::error('Groq API key not configured');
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
                $model = 'meta-llama/llama-4-scout-17b-16e-instruct';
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
                $model       = 'llama-3.3-70b-versatile';
                $userContent = $userText;
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'       => $model,
                'messages'    => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user',   'content' => $userContent],
                ],
                'max_tokens'  => 500,
                'temperature' => 0.7,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['choices'][0]['message']['content'] ?? null;
            } else {
                Log::error('Groq API error: ' . $response->body());
                return null;
                // return $response->body();
            }

        } catch (\Exception $e) {
            Log::error('Groq API exception: ' . $e->getMessage());
            return null;
        }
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