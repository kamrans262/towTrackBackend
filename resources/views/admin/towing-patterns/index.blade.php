@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="mb-1">Towing Pattern Zones</h3>
            <p class="mb-0 text-muted">Manage the city, zone, intensity, and map boundary fields used by the mobile app.</p>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="GET" action="{{ route('admin.towing-patterns.index') }}" class="mb-4">
                <label for="city-filter" class="form-label fw-bold">Load a city</label>
                <div class="d-flex gap-2">
                    <select id="city-filter" name="city" class="form-select">
                        @foreach ($cities as $availableCity)
                            <option value="{{ $availableCity }}" @selected($city === $availableCity)>{{ $availableCity }}</option>
                        @endforeach
                        @if (!$cities->contains($city))
                            <option value="{{ $city }}" selected>{{ $city }}</option>
                        @endif
                    </select>
                    <button class="btn btn-outline-primary" type="submit">Load</button>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.towing-patterns.update') }}">
                @csrf
                <div class="mb-3">
                    <label for="city" class="form-label fw-bold">City</label>
                    <input id="city" name="city" class="form-control" maxlength="100" required value="{{ old('city', $city) }}">
                </div>

                <div id="removed-zones"></div>
                <div id="zone-rows">
                    @foreach (old('patterns', $zoneRows) as $index => $zone)
                        <div class="border rounded p-3 mb-3 zone-row" data-existing-zip="{{ $zone['zip_code'] ?? '' }}">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Zone</h5>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-zone">Remove</button>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">ZIP / zone code</label>
                                    <input name="patterns[{{ $index }}][zip_code]" class="form-control" maxlength="10" required value="{{ $zone['zip_code'] ?? '' }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Intensity</label>
                                    <select name="patterns[{{ $index }}][intensity]" class="form-select" required>
                                        @foreach (['high' => 'High', 'medium' => 'Medium', 'low' => 'Low'] as $value => $label)
                                            <option value="{{ $value }}" @selected(($zone['intensity'] ?? 'medium') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Boundary coordinates</label>
                                    <textarea name="patterns[{{ $index }}][boundary_text]" class="form-control font-monospace" rows="4" placeholder="30.2000,71.4000&#10;30.2000,71.4100&#10;30.2100,71.4100">{{ $zone['boundary_text'] ?? '' }}</textarea>
                                    <small class="text-muted">Optional. Enter one latitude,longitude pair per line; use at least three lines for a map zone.</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button id="add-zone" type="button" class="btn btn-outline-secondary mb-3">Add Zone</button>
                <div>
                    <button class="btn btn-primary" type="submit">Save Zones</button>
                </div>
            </form>
        </div>
    </div>

    <template id="zone-template">
        <div class="border rounded p-3 mb-3 zone-row">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Zone</h5>
                <button type="button" class="btn btn-sm btn-outline-danger remove-zone">Remove</button>
            </div>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">ZIP / zone code</label>
                    <input name="patterns[__INDEX__][zip_code]" class="form-control" maxlength="10" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Intensity</label>
                    <select name="patterns[__INDEX__][intensity]" class="form-select" required>
                        <option value="high">High</option>
                        <option value="medium" selected>Medium</option>
                        <option value="low">Low</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Boundary coordinates</label>
                    <textarea name="patterns[__INDEX__][boundary_text]" class="form-control font-monospace" rows="4" placeholder="30.2000,71.4000&#10;30.2000,71.4100&#10;30.2100,71.4100"></textarea>
                    <small class="text-muted">Optional. Enter one latitude,longitude pair per line; use at least three lines for a map zone.</small>
                </div>
            </div>
        </div>
    </template>
@endsection

@section('js')
    <script>
        (() => {
            const rows = document.getElementById('zone-rows');
            const template = document.getElementById('zone-template');
            let nextIndex = rows.querySelectorAll('.zone-row').length;

            document.getElementById('add-zone').addEventListener('click', () => {
                rows.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(nextIndex++)));
            });

            rows.addEventListener('click', (event) => {
                if (!event.target.classList.contains('remove-zone')) return;
                if (rows.querySelectorAll('.zone-row').length > 1) {
                    const row = event.target.closest('.zone-row');
                    const existingZip = row.dataset.existingZip;
                    if (existingZip) {
                        const removed = document.createElement('input');
                        removed.type = 'hidden';
                        removed.name = 'removed_zip_codes[]';
                        removed.value = existingZip;
                        document.getElementById('removed-zones').appendChild(removed);
                    }
                    row.remove();
                }
            });
        })();
    </script>
@endsection
