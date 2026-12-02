<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Student Details</title></head>
<body>
<nav><a href="/students">Students</a> | <a href="/courses">Courses</a></nav>
<hr>
@if(session('success'))
    <p>{{ session('success') }}</p>
@endif
<h1>Student Details</h1>

<p>
<strong>ID:</strong>
{{ $student->id }}
</p>

<p>
<strong>Name:</strong>
{{ $student->name }}
</p>

<p>
<strong>Email:</strong>
{{ $student->email }}
</p>

<p>
<strong>Phone:</strong>
{{ $student->phone }}
</p>

<p>
<strong>Address:</strong>
{{ $student->address }}
</p>

<p>
<strong>Date of Birth:</strong>
{{ $student->date_of_birth }}
</p>


<a href="/students/{{ $student->id }}/edit">
Edit Student
</a>


<br>

<a href="/students">
Back to Students
</a>
</body>
</html>
