@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
<h1>Create Course</h1>

@include('partials.errors')

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
    </div>

    <div>
        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description') }}</textarea>
    </div>

    <div>
        <label for="duration">Duration (weeks)</label>
        <input type="number" id="duration" name="duration" min="1" value="{{ old('duration') }}" required>
    </div>

    <div>
        <label for="fee">Fee</label>
        <input type="number" id="fee" name="fee" min="0" step="0.01" value="{{ old('fee') }}" required>
    </div>

    <div>
        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty" required>
            @foreach(['Easy', 'Medium', 'Hard'] as $difficulty)
                <option value="{{ $difficulty }}" @selected(old('difficulty') === $difficulty)>{{ $difficulty }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="is_active">Active</label>
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', true))>
    </div>

    <button type="submit">Create Course</button>
</form>

<a href="{{ route('courses.index') }}">Back to Courses</a>
@endsection
