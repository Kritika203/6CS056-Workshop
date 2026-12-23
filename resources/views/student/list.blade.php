@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Academic management</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Students</h1>
        <p class="mt-2 text-sm text-slate-600">View and manage student contact and enrollment records.</p>
    </div>
    <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
        Create Student
    </a>
</div>

<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-200 p-4 sm:p-5">
        <div class="max-w-md space-y-1.5">
            <label for="student-search" class="block text-sm font-medium text-slate-700">Search students</label>
            <input id="student-search" type="search" autocomplete="off" placeholder="Name, email or phone"
                   class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>
        <p id="student-data-status" role="status" aria-live="polite" class="mt-2 min-h-5 text-sm text-slate-500">Loading students...</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-600">
                <tr>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Email</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Phone</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody id="student-rows" class="divide-y divide-slate-100 text-slate-700"
                   data-data-url="{{ route('students.data') }}"
                   data-show-url="{{ route('students.show', ['student' => '__STUDENT_ID__']) }}"
                   data-edit-url="{{ route('students.edit', ['student' => '__STUDENT_ID__']) }}"
                   data-delete-url="{{ route('students.destroy', ['student' => '__STUDENT_ID__']) }}"></tbody>
        </table>
    </div>

    <div class="flex flex-col gap-3 border-t border-slate-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
        <span id="students-page" class="text-sm text-slate-600">Page 1 of 1</span>
        <div class="pagination-controls flex items-center gap-2">
            <button id="students-previous" type="button" disabled class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50">
                Previous
            </button>
            <button id="students-next" type="button" disabled class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50">
                Next
            </button>
        </div>
    </div>
</section>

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
        cell.className = 'whitespace-nowrap px-4 py-3';
        cell.textContent = value;
        row.appendChild(cell);
    };

    const renderStudents = (students) => {
        rows.replaceChildren();
        if (students.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.className = 'px-4 py-10 text-center text-slate-500';
            cell.colSpan = 5;
            cell.textContent = 'No students found.';
            row.appendChild(cell);
            rows.appendChild(row);
            return;
        }

        students.forEach((student) => {
            const row = document.createElement('tr');
            row.className = 'transition-colors hover:bg-slate-50';
            appendCell(row, student.id);
            const nameCell = document.createElement('td');
            nameCell.className = 'whitespace-nowrap px-4 py-3 font-medium text-slate-900';
            nameCell.textContent = student.name;
            row.appendChild(nameCell);
            appendCell(row, student.email);
            appendCell(row, student.phone);

            const actions = document.createElement('td');
            actions.className = 'whitespace-nowrap px-4 py-3';
            const viewLink = document.createElement('a');
            viewLink.className = 'mr-3 font-medium text-blue-700 hover:text-blue-900';
            viewLink.href = actionUrl(rows.dataset.showUrl, student.id);
            viewLink.textContent = 'View';
            const editLink = document.createElement('a');
            editLink.className = 'mr-3 font-medium text-slate-700 hover:text-slate-900';
            editLink.href = actionUrl(rows.dataset.editUrl, student.id);
            editLink.textContent = 'Edit';
            actions.append(viewLink, editLink);

            const form = document.createElement('form');
            form.action = actionUrl(rows.dataset.deleteUrl, student.id);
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
