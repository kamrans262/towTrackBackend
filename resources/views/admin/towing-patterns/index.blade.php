@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="mb-1">Towing Pattern Zones</h3>
            <p class="mb-0 text-muted">Maintain city zones, intensity, and polygon boundaries used by the mobile map.</p>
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
                <div class="mb-3">
                    <label for="patterns_json" class="form-label fw-bold">Zones (JSON)</label>
                    <textarea id="patterns_json" name="patterns_json" class="form-control font-monospace" rows="20" required>{{ old('patterns_json', $patternsJson ?: "[\n  {\n    \"zip_code\": \"ZONE-001\",\n    \"intensity\": \"medium\",\n    \"boundary\": [[30.2, 71.4], [30.2, 71.41], [30.21, 71.41]]\n  }\n]") }}</textarea>
                    <small class="form-text text-muted">Use latitude/longitude pairs in this order: [latitude, longitude]. Use only verified boundaries and activity data. Saving updates listed zones and leaves other zones in this city unchanged.</small>
                </div>
                <button class="btn btn-primary" type="submit">Save Zones</button>
            </form>
        </div>
    </div>
@endsection
