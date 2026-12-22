<div class="mb-3">
    <label class="form-label">City Name</label>
    <input type="text" name="city_name" class="form-control" value="{{ old('city_name', $lookup->city_name ?? '') }}"
        required>
</div>
<div class="mb-3">
    <label class="form-label">City Code</label>
    <input type="text" name="city_code" class="form-control" value="{{ old('city_code', $lookup->city_code ?? '') }}"
        required>
</div>
<div class="mb-3">
    <label class="form-label">Lookup URL</label>
    <input type="url" name="lookup_url" class="form-control"
        value="{{ old('lookup_url', $lookup->lookup_url ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Button Text</label>
    <input type="text" name="button_text" class="form-control"
        value="{{ old('button_text', $lookup->button_text ?? '') }}" required>
</div>
{{-- <div class="mb-3">
    <label class="form-label">Type</label>
    <input type="text" name="type" class="form-control" value="{{ old('type', $lookup->type ?? '') }}">
</div> --}}
<div class="mb-3">
    <label class="form-label">Tips (Add multiple)</label>
    <div id="tips-wrapper">
        @php
            $tips = old('tips', $lookup->tips ?? []);
            if (!is_array($tips)) {
                $tips = json_decode($tips, true) ?: [];
            }
        @endphp
        @foreach ($tips as $tip)
            <input type="text" name="tips[]" class="form-control mb-2" value="{{ $tip }}">
        @endforeach
        <input type="text" name="tips[]" class="form-control mb-2" placeholder="Enter a tip">
    </div>
    <button type="button" class="btn btn-secondary btn-sm" onclick="addTip()">+ Add Tip</button>
</div>

<script>
    function addTip() {
        let wrapper = document.getElementById('tips-wrapper');
        let input = document.createElement('input');
        input.type = 'text';
        input.name = 'tips[]';
        input.className = 'form-control mb-2';
        input.placeholder = 'Enter a tip';
        wrapper.appendChild(input);
    }
</script>
