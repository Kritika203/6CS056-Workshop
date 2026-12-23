@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="mb-6">
    <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Academic management</p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Edit Course</h1>
    <p class="mt-2 text-sm text-slate-600">Update the details for {{ $course->name }}.</p>
</div>

<section class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    @include('partials.errors')

    <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <x-form-input name="name" label="Name" :value="$course->name" required />
        <x-form-textarea name="description" label="Description" :value="$course->description" rows="4" />

        <div class="grid gap-6 sm:grid-cols-2">
            <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration" required />
            <x-form-input name="fee" label="Fee" type="number" min="0" step="0.01" :value="$course->fee" required />
        </div>

        <x-form-select
            name="difficulty"
            label="Difficulty"
            :options="['Easy' => 'Easy', 'Medium' => 'Medium', 'Hard' => 'Hard']"
            :value="$course->difficulty"
            required
        />

        <div class="space-y-1.5">
            <span class="block text-sm font-medium text-slate-700">Course status</span>
            <label for="is_active" class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $course->is_active))
                       class="size-4 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500">
                Active
            </label>
        </div>

        <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-5">
            <x-button type="submit">Update Course</x-button>
            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50">
                Back to Courses
            </a>
        </div>
    </form>
</section>
@endsection
