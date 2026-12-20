{{-- Shared by the add and rename forms. --}}
@csrf

<label>
    Name
    <input type="text" name="name" @error('name') aria-invalid="true" @enderror value="{{ old('name', $section->name) }}" maxlength="50" placeholder="Keyboard" required>
    @error('name') <small>{{ $message }}</small> @enderror
</label>
