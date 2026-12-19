@extends('layouts.app')

@section('title', 'Students')

@section('content')
<h1>Students</h1>

<a href="{{ route('students.create') }}">Create Student</a>

<div class="search-controls">
<label for="student-search">Search students</label>
<input id="student-search" type="search" autocomplete="off" placeholder="Name, email or phone">
</div>
<p id="student-data-status" role="status" aria-live="polite">Loading students...</p>

<table border="1" cellpadding="10">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Actions</th>
</tr>
</thead>

<tbody id="student-rows"
data-data-url="{{ route('students.data') }}"
data-show-url="{{ route('students.show', ['student' => '__STUDENT_ID__']) }}"
data-edit-url="{{ route('students.edit', ['student' => '__STUDENT_ID__']) }}"
data-delete-url="{{ route('students.destroy', ['student' => '__STUDENT_ID__']) }}"></tbody>
</table>

<div class="pagination-controls">
<button id="students-previous" type="button" disabled>Previous</button>
<span id="students-page">Page 1 of 1</span>
<button id="students-next" type="button" disabled>Next</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('student-search');
    const rows = document.getElementById('student-rows');
    const status = document.getElementById('student-data-status');
    const previousButton = document.getElementById('students-previous');
    const nextButton = document.getElementById('students-next');
    const pageIndicator = document.getElementById('students-page');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let currentPage = 1;
    let lastPage = 1;
    let debounceTimer;
    let activeController;

    const actionUrl = (template, id) => template.replace('__STUDENT_ID__', encodeURIComponent(id));
    const appendCell = (row, value) => {
        const cell = document.createElement('td');
        cell.textContent = value;
        row.appendChild(cell);
    };

    const renderStudents = (students) => {
        rows.replaceChildren();
        if (students.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 5;
            cell.textContent = 'No students found.';
            row.appendChild(cell);
            rows.appendChild(row);
            return;
        }

        students.forEach((student) => {
            const row = document.createElement('tr');
            appendCell(row, student.id);
            appendCell(row, student.name);
            appendCell(row, student.email);
            appendCell(row, student.phone);

            const actions = document.createElement('td');
            const viewLink = document.createElement('a');
            viewLink.href = actionUrl(rows.dataset.showUrl, student.id);
            viewLink.textContent = 'View';
            const editLink = document.createElement('a');
            editLink.href = actionUrl(rows.dataset.editUrl, student.id);
            editLink.textContent = 'Edit';
            actions.append(viewLink, document.createTextNode(' '), editLink, document.createTextNode(' '));

            const form = document.createElement('form');
            form.action = actionUrl(rows.dataset.deleteUrl, student.id);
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

    const loadStudents = async (page, controller) => {
        status.setAttribute('role', 'status');
        status.textContent = 'Loading students...';
        const params = new URLSearchParams({ page: String(page) });
        const term = searchInput.value.trim();
        if (term !== '') {
            params.set('search', term);
        }

        try {
            const response = await fetch(`${rows.dataset.dataUrl}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!response.ok) {
                throw new Error(`Student request failed (${response.status}).`);
            }
            const result = await response.json();
            if (controller.signal.aborted || activeController !== controller) {
                return;
            }
            currentPage = result.current_page;
            lastPage = result.last_page;
            renderStudents(result.students);
            pageIndicator.textContent = `Page ${currentPage} of ${lastPage}`;
            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
            status.textContent = result.students.length === 0 ? 'No matching students.' : '';
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            if (activeController === controller) {
                status.textContent = 'Unable to load students. Please try again.';
                status.setAttribute('role', 'alert');
            }
        }
    };

    const requestPage = (page) => {
        clearTimeout(debounceTimer);
        activeController?.abort();
        const controller = new AbortController();
        activeController = controller;
        loadStudents(page, controller);
    };

    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        activeController?.abort();
        const controller = new AbortController();
        activeController = controller;
        currentPage = 1;
        debounceTimer = setTimeout(() => loadStudents(1, controller), 300);
    });
    previousButton.addEventListener('click', () => {
        if (currentPage > 1) {
            requestPage(currentPage - 1);
        }
    });
    nextButton.addEventListener('click', () => {
        if (currentPage < lastPage) {
            requestPage(currentPage + 1);
        }
    });
    requestPage(1);
});
</script>
@endsection
