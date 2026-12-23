@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Academic management</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Courses</h1>
        <p class="mt-2 text-sm text-slate-600">Browse and manage the courses offered by your institute.</p>
    </div>
    <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
        Create Course
    </a>
</div>

<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-200 p-4 sm:p-5">
        <div class="max-w-md space-y-1.5">
            <label for="course-search" class="block text-sm font-medium text-slate-700">Search courses</label>
            <input id="course-search" type="search" autocomplete="off" placeholder="Enter a course name"
                   class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>
        <p id="course-search-status" role="status" aria-live="polite" class="mt-2 min-h-5 text-sm text-slate-500"></p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-600">
                <tr>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Duration</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Fee</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Difficulty</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Active</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody id="course-rows" class="divide-y divide-slate-100 text-slate-700"
                   data-search-url="{{ route('courses.search') }}"
                   data-show-url="{{ route('courses.show', ['course' => '__COURSE_ID__']) }}"
                   data-edit-url="{{ route('courses.edit', ['course' => '__COURSE_ID__']) }}"
                   data-delete-url="{{ route('courses.destroy', ['course' => '__COURSE_ID__']) }}">
                @forelse($courses as $course)
                    <tr class="transition-colors hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $course->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <a class="mr-3 font-medium text-blue-700 hover:text-blue-900" href="{{ route('courses.show', $course) }}">View</a>
                            <a class="mr-3 font-medium text-slate-700 hover:text-slate-900" href="{{ route('courses.edit', $course) }}">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" variant="danger" class="px-2.5 py-1.5">Delete</x-button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-slate-500">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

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
        cell.className = 'whitespace-nowrap px-4 py-3';
        cell.textContent = value;
        row.appendChild(cell);
    };

    const renderCourses = (courses) => {
        rows.replaceChildren();

        if (courses.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.className = 'px-4 py-10 text-center text-slate-500';
            cell.colSpan = 7;
            cell.textContent = 'No courses found.';
            row.appendChild(cell);
            rows.appendChild(row);
            return;
        }

        courses.forEach((course) => {
            const row = document.createElement('tr');
            row.className = 'transition-colors hover:bg-slate-50';
            appendCell(row, course.id);
            const nameCell = document.createElement('td');
            nameCell.className = 'whitespace-nowrap px-4 py-3 font-medium text-slate-900';
            nameCell.textContent = course.name;
            row.appendChild(nameCell);
            appendCell(row, `${course.duration} weeks`);
            appendCell(row, new Intl.NumberFormat('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }).format(Number(course.fee)));
            appendCell(row, course.difficulty);
            appendCell(row, course.is_active ? 'Yes' : 'No');

            const actions = document.createElement('td');
            actions.className = 'whitespace-nowrap px-4 py-3';
            const viewLink = document.createElement('a');
            viewLink.className = 'mr-3 font-medium text-blue-700 hover:text-blue-900';
            viewLink.href = actionUrl(rows.dataset.showUrl, course.id);
            viewLink.textContent = 'View';
            const editLink = document.createElement('a');
            editLink.className = 'mr-3 font-medium text-slate-700 hover:text-slate-900';
            editLink.href = actionUrl(rows.dataset.editUrl, course.id);
            editLink.textContent = 'Edit';
            actions.append(viewLink, editLink);

            const form = document.createElement('form');
            form.action = actionUrl(rows.dataset.deleteUrl, course.id);
            form.method = 'POST';
            form.className = 'inline';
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
            button.className = 'inline-flex items-center justify-center rounded-md bg-red-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2';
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
