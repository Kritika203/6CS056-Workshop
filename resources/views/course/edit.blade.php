@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<h1>Edit Course</h1>

@include('partials.errors')

<form action="{{ route('courses.update', $course) }}" method="POST">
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

<a href="{{ route('courses.index') }}">Back to Courses</a>
@endsection
