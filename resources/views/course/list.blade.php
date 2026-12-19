@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<h1>Courses</h1>

<a href="{{ route('courses.create') }}">Create Course</a>

<div class="search-controls">
    <label for="course-search">Search courses</label>
    <input id="course-search" type="search" autocomplete="off" placeholder="Enter a course name">
</div>
<p id="course-search-status" role="status" aria-live="polite"></p>

<table border="1" cellpadding="10">
    <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Duration</th>
        <th>Fee</th>
        <th>Difficulty</th>
        <th>Active</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody id="course-rows"
        data-search-url="{{ route('courses.search') }}"
        data-show-url="{{ route('courses.show', ['course' => '__COURSE_ID__']) }}"
        data-edit-url="{{ route('courses.edit', ['course' => '__COURSE_ID__']) }}"
        data-delete-url="{{ route('courses.destroy', ['course' => '__COURSE_ID__']) }}">
    @forelse($courses as $course)
        <tr>
            <td>{{ $course->id }}</td>
            <td>{{ $course->name }}</td>
            <td>{{ $course->duration }} weeks</td>
            <td>{{ number_format($course->fee, 2) }}</td>
            <td>{{ $course->difficulty }}</td>
            <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
            <td>
                <a href="{{ route('courses.show', $course) }}">View</a>
                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">No courses found.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('course-search');
    const rows = document.getElementById('course-rows');
    const status = document.getElementById('course-search-status');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let debounceTimer;
    let activeController;

    const actionUrl = (template, id) => template.replace('__COURSE_ID__', encodeURIComponent(id));
    const appendCell = (row, value) => {
        const cell = document.createElement('td');
        cell.textContent = value;
        row.appendChild(cell);
    };

    const renderCourses = (courses) => {
        rows.replaceChildren();

        if (courses.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.textContent = 'No courses found.';
            row.appendChild(cell);
            rows.appendChild(row);
            return;
        }

        courses.forEach((course) => {
            const row = document.createElement('tr');
            appendCell(row, course.id);
            appendCell(row, course.name);
            appendCell(row, `${course.duration} weeks`);
            appendCell(row, new Intl.NumberFormat('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }).format(Number(course.fee)));
            appendCell(row, course.difficulty);
            appendCell(row, course.is_active ? 'Yes' : 'No');

            const actions = document.createElement('td');
            const viewLink = document.createElement('a');
            viewLink.href = actionUrl(rows.dataset.showUrl, course.id);
            viewLink.textContent = 'View';
            const editLink = document.createElement('a');
            editLink.href = actionUrl(rows.dataset.editUrl, course.id);
            editLink.textContent = 'Edit';
            actions.append(viewLink, document.createTextNode(' '), editLink, document.createTextNode(' '));

            const form = document.createElement('form');
            form.action = actionUrl(rows.dataset.deleteUrl, course.id);
            form.method = 'POST';
            form.style.display = 'inline';
            const token = document.createElement('input');
            token.type = 'hidden';
            token.name = '_token';
            token.value = csrfToken;
            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';
            const button = document.createElement('button');
            button.type = 'submit';
            button.textContent = 'Delete';
            form.append(token, method, button);
            actions.appendChild(form);
            row.appendChild(actions);
            rows.appendChild(row);
        });
    };

    const searchCourses = async (term, controller) => {
        status.textContent = 'Searching courses...';
        const params = new URLSearchParams({ search: term });

        try {
            const response = await fetch(`${rows.dataset.searchUrl}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!response.ok) {
                throw new Error(`Course search failed (${response.status}).`);
            }
            const result = await response.json();
            if (controller.signal.aborted || activeController !== controller) {
                return;
            }
            renderCourses(result.courses);
            status.textContent = result.courses.length === 0 ? 'No matching courses.' : '';
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            if (activeController === controller) {
                status.textContent = 'Unable to search courses. Please try again.';
                status.setAttribute('role', 'alert');
            }
        }
    };

    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        activeController?.abort();
        const controller = new AbortController();
        activeController = controller;
        status.setAttribute('role', 'status');
        debounceTimer = setTimeout(() => searchCourses(searchInput.value.trim(), controller), 300);
    });
});
</script>
@endsection
