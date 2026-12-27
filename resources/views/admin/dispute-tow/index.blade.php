@extends('layouts.admin')

@section('content')
    @php
        $stateInstructionLines = [];
        foreach ($content['state_instructions'] ?? [] as $state => $towTypes) {
            foreach ($towTypes as $towType => $steps) {
                foreach ($steps as $step) {
                    $stateInstructionLines[] = $state . ' | ' . $towType . ' | ' . $step;
                }
            }
        }

        $scoringRuleLines = [];
        foreach ($content['scoring_rules'] ?? [] as $state => $towTypes) {
            foreach ($towTypes as $towType => $rules) {
                foreach ($rules as $rule) {
                    $conditionParts = [];
                    foreach ($rule['answers'] ?? [] as $questionIndex => $answer) {
                        $conditionParts[] = $questionIndex . '=' . $answer;
                    }
                    $scoringRuleLines[] = $state . ' | ' . $towType . ' | ' . implode(';', $conditionParts) . ' | ' . ($rule['outcome'] ?? 'unclear');
                }
            }
        }
    @endphp

    <div class="card">
        <div class="card-header">
            <h3 class="mb-1">Dispute a Tow Content</h3>
            <p class="mb-0 text-muted">Manage the mobile quiz and its location-specific guidance. Changes are served from the backend.</p>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.dispute-tow.update') }}">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-bold">Questions</label>
                    <textarea name="questions_text" rows="8" class="form-control" required>{{ old('questions_text', implode("\n", $content['questions'] ?? [])) }}</textarea>
                    <small class="text-muted">One question per line. Question indexes start at 0 for scoring rules.</small>
                    @error('questions_text') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Supported states and districts</label>
                    <textarea name="states_text" rows="5" class="form-control" required>{{ old('states_text', implode("\n", $content['states'] ?? [])) }}</textarea>
                    <small class="text-muted">One location per line. Names must match the state names used below.</small>
                    @error('states_text') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <h5>Result content</h5>
                @foreach (['may_have_grounds' => 'May have grounds', 'unclear' => 'Unclear', 'unlikely' => 'Unlikely'] as $key => $title)
                    <div class="border rounded p-3 mb-3">
                        <h6>{{ $title }}</h6>
                        <div class="mb-2">
                            <label class="form-label">Result label</label>
                            <input name="outcomes[{{ $key }}][label]" class="form-control" maxlength="100"
                                value="{{ old("outcomes.$key.label", $content['outcomes'][$key]['label'] ?? $title) }}" required>
                            @error("outcomes.$key.label") <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="form-label">Result explanation</label>
                            <textarea name="outcomes[{{ $key }}][description]" rows="3" class="form-control" required>{{ old("outcomes.$key.description", $content['outcomes'][$key]['description'] ?? '') }}</textarea>
                            @error("outcomes.$key.description") <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>
                @endforeach

                <div class="mb-4">
                    <label class="form-label fw-bold">General next steps</label>
                    <textarea name="general_next_steps_text" rows="5" class="form-control">{{ old('general_next_steps_text', implode("\n", $content['general_next_steps'] ?? [])) }}</textarea>
                    <small class="text-muted">One step per line. These appear when no state-specific instructions exist.</small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">State and tow-type instructions</label>
                    <textarea name="state_instructions_text" rows="8" class="form-control font-monospace">{{ old('state_instructions_text', implode("\n", $stateInstructionLines)) }}</textarea>
                    <small class="text-muted">
                        One instruction per line in this format:
                        <code>Texas | City | Request the written reason for the tow.</code>
                        Use <code>Private company</code> for private tows.
                    </small>
                    @error('state_instructions_text') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Scoring rules</label>
                    <textarea name="scoring_rules_text" rows="8" class="form-control font-monospace">{{ old('scoring_rules_text', implode("\n", $scoringRuleLines)) }}</textarea>
                    <small class="text-muted">
                        One rule per line:
                        <code>Texas | City | 0=No;2=Yes | may_have_grounds</code>.
                        Allowed answers are Yes, No, and Not sure. Allowed outcomes are
                        <code>may_have_grounds</code>, <code>unclear</code>, and <code>unlikely</code>.
                        Rules are checked from top to bottom; first match wins. No match displays Unclear.
                    </small>
                    @error('scoring_rules_text') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Disclaimer</label>
                    <textarea name="disclaimer" rows="3" class="form-control" required>{{ old('disclaimer', $content['disclaimer'] ?? '') }}</textarea>
                    @error('disclaimer') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Save Dispute a Tow Content</button>
            </form>
        </div>
    </div>
@endsection
