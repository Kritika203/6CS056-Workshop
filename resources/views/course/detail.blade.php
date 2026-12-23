@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<div class="mb-6">
    <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Academic management</p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Course Details</h1>
    <p class="mt-2 text-sm text-slate-600">Course information and current status.</p>
</div>

<section class="max-w-4xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <div class="flex flex-col gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm text-slate-500">Course #{{ $course->id }}</p>
            <h2 class="mt-1 text-2xl font-semibold text-slate-900">{{ $course->name }}</h2>
        </div>
        <span @class([
            'inline-flex w-fit items-center rounded-full px-3 py-1 text-sm font-medium',
            'bg-emerald-50 text-emerald-700' => $course->is_active,
            'bg-slate-100 text-slate-600' => !$course->is_active,
        ])>
            {{ $course->is_active ? 'Active' : 'Inactive' }}
        </span>
    </div>

    <dl class="mt-6 grid gap-x-8 gap-y-6 sm:grid-cols-2">
        <div>
            <dt class="text-sm font-medium text-slate-500">Duration</dt>
            <dd class="mt-1 text-base text-slate-900">{{ $course->duration }} weeks</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-slate-500">Fee</dt>
            <dd class="mt-1 text-base text-slate-900">{{ number_format($course->fee, 2) }}</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-slate-500">Difficulty</dt>
            <dd class="mt-1 text-base text-slate-900">{{ $course->difficulty }}</dd>
        </div>
        <div class="sm:col-span-2">
            <dt class="text-sm font-medium text-slate-500">Description</dt>
            <dd class="mt-1 whitespace-pre-line text-base text-slate-900">{{ $course->description ?: 'No description provided.' }}</dd>
        </div>
    </dl>

    <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-5">
        <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700">
            Edit Course
        </a>
        <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50">
            Back to Courses
        </a>
    </div>
</section>
@endsection
