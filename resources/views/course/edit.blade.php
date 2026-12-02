<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Edit Course</title></head>
<body>
<nav><a href="/students">Students</a> | <a href="/courses">Courses</a></nav>
<hr>
@if(session('success'))
    <p>{{ session('success') }}</p>
@endif
<h1>Edit Course</h1>

@if($errors->any())
    <div>
        <h3>Please fix the following errors:</h3>

        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/courses/{{ $course->id }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}" required>
    </div>

    <div>
        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
    </div>

    <div>
        <label for="duration">Duration (weeks)</label>
        <input type="number" id="duration" name="duration" min="1" value="{{ old('duration', $course->duration) }}" required>
    </div>

    <div>
        <label for="fee">Fee</label>
        <input type="number" id="fee" name="fee" min="0" step="0.01" value="{{ old('fee', $course->fee) }}" required>
    </div>

    <div>
        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty" required>
            @foreach(['Easy', 'Medium', 'Hard'] as $difficulty)
                <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty) === $difficulty)>{{ $difficulty }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="is_active">Active</label>
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $course->is_active))>
    </div>

    <button type="submit">Update Course</button>
</form>

<a href="/courses">Back to Courses</a>
</body>
</html>
