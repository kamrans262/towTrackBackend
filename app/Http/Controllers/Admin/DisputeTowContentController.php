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
            'state_instructions_text' => 'nullable|string|max:50000',
            'scoring_rules_text' => 'nullable|string|max:50000',
        ]);

        $questions = $this->lines($data['questions_text']);
        $states = $this->lines($data['states_text']);
        if (!$questions) {
            throw ValidationException::withMessages(['questions_text' => 'Add at least one question.']);
        }
        if (!$states) {
            throw ValidationException::withMessages(['states_text' => 'Add at least one supported location.']);
        }

        $stateInstructions = $this->parseStateInstructions(
            $data['state_instructions_text'] ?? '',
            $states
        );
        $scoringRules = $this->parseScoringRules(
            $data['scoring_rules_text'] ?? '',
            $states,
            count($questions)
        );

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

    private function parseStateInstructions(string $text, array $states): array
    {
        $result = [];
        foreach ($this->lines($text) as $line) {
            $parts = array_map('trim', explode('|', $line, 3));
            if (count($parts) !== 3 ||
                !in_array($parts[0], $states, true) ||
                !in_array($parts[1], ['City', 'Private company'], true) ||
                $parts[2] === '') {
                throw ValidationException::withMessages([
                    'state_instructions_text' => 'Each line must be: State | City or Private company | instruction.',
                ]);
            }
            $result[$parts[0]][$parts[1]][] = $parts[2];
        }
        return $result;
    }

    private function parseScoringRules(string $text, array $states, int $questionCount): array
    {
        $result = [];
        $allowedAnswers = ['Yes', 'No', 'Not sure'];
        $allowedOutcomes = ['may_have_grounds', 'unclear', 'unlikely'];

        foreach ($this->lines($text) as $line) {
            $parts = array_map('trim', explode('|', $line, 4));
            if (count($parts) !== 4 ||
                !in_array($parts[0], $states, true) ||
                !in_array($parts[1], ['City', 'Private company'], true) ||
                !in_array($parts[3], $allowedOutcomes, true)) {
                throw ValidationException::withMessages([
                    'scoring_rules_text' => 'Each line must be: State | City or Private company | questionIndex=answer;... | outcome.',
                ]);
            }

            $conditions = [];
            foreach (explode(';', $parts[2]) as $condition) {
                $pair = array_map('trim', explode('=', $condition, 2));
                if (count($pair) !== 2 ||
                    !ctype_digit($pair[0]) ||
                    (int) $pair[0] >= $questionCount ||
                    !in_array($pair[1], $allowedAnswers, true)) {
                    throw ValidationException::withMessages([
                        'scoring_rules_text' => 'Use valid question indexes and answers: Yes, No, or Not sure.',
                    ]);
                }
                $conditions[$pair[0]] = $pair[1];
            }

            if (!$conditions) {
                throw ValidationException::withMessages([
                    'scoring_rules_text' => 'Every scoring rule needs at least one answer condition.',
                ]);
            }

            $result[$parts[0]][$parts[1]][] = [
                'answers' => $conditions,
                'outcome' => $parts[3],
            ];
        }

        return $result;
    }
}
