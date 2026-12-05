<x-form-input name="name" label="Name" :value="$course->name" />
<x-form-textarea name="description" label="Description" :value="$course->description" />
<x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration" />
<x-form-input name="course_fee" label="Fee" type="number" step="0.01" min="0" :value="$course->course_fee" />

<div class="form-group">
    <label for="difficulty_level">Difficulty</label>
    <select id="difficulty_level" name="difficulty_level" required>
        @foreach(['Beginner', 'Intermediate', 'Advanced'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty_level', $course->difficulty_level) === $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>
    @error('difficulty_level')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group checkbox">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1"
        @checked(old('is_active', $course->is_active))>
    <label for="is_active">Active</label>
</div>
