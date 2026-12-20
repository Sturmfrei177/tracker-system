{{-- Shared by the add and edit forms. old() keeps what was typed when a rule fails. --}}
@csrf

<label>
    Code
    <input type="text" name="code" @error('code') aria-invalid="true" @enderror value="{{ old('code', $instrument->code) }}" maxlength="20" placeholder="FL-02" required>
    @error('code') <small>{{ $message }}</small> @enderror
</label>

<label>
    Name
    <input type="text" name="name" @error('name') aria-invalid="true" @enderror value="{{ old('name', $instrument->name) }}" maxlength="100" required>
    @error('name') <small>{{ $message }}</small> @enderror
</label>

<label>
    Section
    <select name="section_id" @error('section_id') aria-invalid="true" @enderror required>
        <option value="">Choose a section</option>
        @foreach ($sections as $section)
            <option value="{{ $section->id }}" @selected(old('section_id', $instrument->section_id) == $section->id)>{{ $section->name }}</option>
        @endforeach
    </select>
    @error('section_id') <small>{{ $message }}</small> @enderror
    @if ($sections->isEmpty())
        <small>There are no sections yet. <a href="{{ route('sections.create') }}">Add a section first.</a></small>
    @endif
</label>

<label>
    Brand (optional)
    <input type="text" name="brand" @error('brand') aria-invalid="true" @enderror value="{{ old('brand', $instrument->brand) }}" maxlength="100">
    @error('brand') <small>{{ $message }}</small> @enderror
</label>

<label>
    Condition
    <select name="condition" @error('condition') aria-invalid="true" @enderror required>
        <option value="">Choose a condition</option>
        @foreach ($instrument::CONDITIONS as $condition)
            <option value="{{ $condition }}" @selected(old('condition', $instrument->condition) === $condition)>{{ $condition }}</option>
        @endforeach
    </select>
    @error('condition') <small>{{ $message }}</small> @enderror
</label>
