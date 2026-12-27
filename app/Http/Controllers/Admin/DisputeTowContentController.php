<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DisputeTowContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DisputeTowContentController extends Controller
{
    public function index()
    {
        $record = DisputeTowContent::where('is_active', true)->latest('id')->first();
        $content = $record?->content ?? config('dispute_tow');

        return view('admin.dispute-tow.index', compact('content'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'questions_text' => 'required|string|max:20000',
            'states_text' => 'required|string|max:5000',
            'general_next_steps_text' => 'nullable|string|max:10000',
            'disclaimer' => 'required|string|max:2000',
            'outcomes.may_have_grounds.label' => 'required|string|max:100',
            'outcomes.may_have_grounds.description' => 'required|string|max:2000',
            'outcomes.unclear.label' => 'required|string|max:100',
            'outcomes.unclear.description' => 'required|string|max:2000',
            'outcomes.unlikely.label' => 'required|string|max:100',
            'outcomes.unlikely.description' => 'required|string|max:2000',
            'state_instructions_json' => 'required|string|max:50000',
            'scoring_rules_json' => 'required|string|max:50000',
        ]);

        $stateInstructions = $this->decodeJsonObject(
            $data['state_instructions_json'],
            'state_instructions_json'
        );
        $scoringRules = $this->decodeJsonObject(
            $data['scoring_rules_json'],
            'scoring_rules_json'
        );
        $this->validateStateInstructions($stateInstructions);
        $this->validateScoringRules($scoringRules);

        $questions = $this->lines($data['questions_text']);
        $states = $this->lines($data['states_text']);
        if (!$questions) {
            throw ValidationException::withMessages(['questions_text' => 'Add at least one question.']);
        }
        if (!$states) {
            throw ValidationException::withMessages(['states_text' => 'Add at least one supported location.']);
        }

        $content = [
            'questions' => $questions,
            'states' => $states,
            'outcomes' => $data['outcomes'],
            'general_next_steps' => $this->lines($data['general_next_steps_text'] ?? ''),
            'state_instructions' => $stateInstructions,
            'scoring_rules' => $scoringRules,
            'disclaimer' => $data['disclaimer'],
        ];

        DB::transaction(function () use ($content) {
            DisputeTowContent::where('is_active', true)->update(['is_active' => false]);
            DisputeTowContent::create([
                'content' => $content,
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('admin.dispute-tow.index')
            ->with('success', 'Dispute a Tow content updated. The mobile app will use it on its next load.');
    }

    private function lines(string $value): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\\r\\n|\\r|\\n/', $value) ?: []),
            fn ($line) => $line !== ''
        ));
    }

    private function decodeJsonObject(string $value, string $field): array
    {
        $decoded = json_decode($value, true);
        if (!is_array($decoded) || ($decoded !== [] && array_is_list($decoded))) {
            throw ValidationException::withMessages([$field => 'Enter a valid JSON object.']);
        }
        return $decoded;
    }

    private function validateStateInstructions(array $content): void
    {
        foreach ($content as $state => $towTypes) {
            if (!is_string($state) || !is_array($towTypes)) {
                throw ValidationException::withMessages([
                    'state_instructions_json' => 'Use state names as keys, then City and Private company keys with arrays of steps.',
                ]);
            }
            foreach ($towTypes as $towType => $steps) {
                if (!in_array($towType, ['City', 'Private company'], true) ||
                    !is_array($steps) ||
                    count(array_filter($steps, 'is_string')) !== count($steps)) {
                    throw ValidationException::withMessages([
                        'state_instructions_json' => 'Each tow type must contain a list of text steps.',
                    ]);
                }
            }
        }
    }

    private function validateScoringRules(array $content): void
    {
        $outcomes = ['may_have_grounds', 'unclear', 'unlikely'];
        $answers = ['Yes', 'No', 'Not sure'];

        foreach ($content as $state => $towTypes) {
            if (!is_string($state) || !is_array($towTypes)) {
                throw ValidationException::withMessages([
                    'scoring_rules_json' => 'Use state names as keys, then City and Private company keys with rule arrays.',
                ]);
            }
            foreach ($towTypes as $towType => $rules) {
                if (!in_array($towType, ['City', 'Private company'], true) || !is_array($rules)) {
                    throw ValidationException::withMessages([
                        'scoring_rules_json' => 'Each tow type must contain a list of rules.',
                    ]);
                }
                foreach ($rules as $rule) {
                    if (!is_array($rule) ||
                        !in_array($rule['outcome'] ?? null, $outcomes, true) ||
                        !is_array($rule['answers'] ?? null) ||
                        empty($rule['answers'])) {
                        throw ValidationException::withMessages([
                            'scoring_rules_json' => 'Each rule needs an answers object and an allowed outcome.',
                        ]);
                    }
                    foreach ($rule['answers'] as $questionIndex => $answer) {
                        if (!ctype_digit((string) $questionIndex) ||
                            !in_array($answer, $answers, true)) {
                            throw ValidationException::withMessages([
                                'scoring_rules_json' => 'Answer conditions must use question indexes and Yes, No, or Not sure.',
                            ]);
                        }
                    }
                }
            }
        }
    }
}
