@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="mb-6">
    <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Academic management</p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Edit Student</h1>
    <p class="mt-2 text-sm text-slate-600">Update the details for {{ $student->name }}.</p>
</div>

<section class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    @include('partials.errors')

    <form action="{{ route('students.update', $student->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid gap-6 sm:grid-cols-2">
            <x-form-input name="name" label="Name" :value="$student->name" />
            <x-form-input name="email" label="Email" type="email" :value="$student->email" />
            <x-form-input name="phone" label="Phone" :value="$student->phone" />
            <x-form-input name="date_of_birth" label="Date of Birth" type="date" :value="$student->date_of_birth?->format('Y-m-d')" />
        </div>

        <x-form-textarea name="address" label="Address" :value="$student->address" rows="4" />

        <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-5">
            <x-button type="submit">Update Student</x-button>
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50">
                Back to Students
            </a>
        </div>
    </form>
</section>
@endsection
