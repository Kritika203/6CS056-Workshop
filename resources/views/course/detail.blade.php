<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Course Details</title></head>
<body>
<nav><a href="/students">Students</a> | <a href="/courses">Courses</a></nav>
<hr>
@if(session('success'))
    <p>{{ session('success') }}</p>
@endif
<h1>Course Details</h1>

<p><strong>ID:</strong> {{ $course->id }}</p>
<p><strong>Name:</strong> {{ $course->name }}</p>
<p><strong>Description:</strong> {{ $course->description }}</p>
<p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
<p><strong>Fee:</strong> {{ number_format($course->fee, 2) }}</p>
<p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
<p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

<a href="/courses/{{ $course->id }}/edit">Edit Course</a>
<a href="/courses">Back to Courses</a>
</body>
</html>
