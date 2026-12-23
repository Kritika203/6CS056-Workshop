@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="mb-6">
    <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Academic management</p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Student Details</h1>
    <p class="mt-2 text-sm text-slate-600">Contact and profile information for this student.</p>
</div>

<section class="max-w-4xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <div class="border-b border-slate-100 pb-6">
        <p class="text-sm text-slate-500">Student #{{ $student->id }}</p>
        <h2 class="mt-1 text-2xl font-semibold text-slate-900">{{ $student->name }}</h2>
    </div>

    <dl class="mt-6 grid gap-x-8 gap-y-6 sm:grid-cols-2">
        <div>
            <dt class="text-sm font-medium text-slate-500">Email</dt>
            <dd class="mt-1 break-words text-base text-slate-900">{{ $student->email }}</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-slate-500">Phone</dt>
            <dd class="mt-1 text-base text-slate-900">{{ $student->phone }}</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-slate-500">Date of Birth</dt>
            <dd class="mt-1 text-base text-slate-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-slate-500">Age</dt>
            <dd class="mt-1 text-base text-slate-900">{{ $student->age ?? 'Not available' }}</dd>
        </div>
        <div class="sm:col-span-2">
            <dt class="text-sm font-medium text-slate-500">Address</dt>
            <dd class="mt-1 whitespace-pre-line text-base text-slate-900">{{ $student->address ?: 'Not provided' }}</dd>
        </div>
    </dl>

    <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-5">
        <a href="{{ route('students.edit', $student->id) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700">
            Edit Student
        </a>
        <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50">
            Back to Students
        </a>
    </div>
</section>
@endsection
