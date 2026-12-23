@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="mx-auto max-w-md">
    <div class="mb-6 text-center">
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Get started</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Create your account</h1>
        <p class="mt-2 text-sm text-slate-600">Register to manage courses and student records.</p>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @include('partials.errors')

        <form method="POST" action="{{ route('register.submit') }}" class="space-y-5">
            @csrf
            <x-form-input name="name" label="Name" :value="old('name')" autocomplete="name" required />
            <x-form-input name="email" label="Email" type="email" :value="old('email')" autocomplete="email" required />
            <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />
            <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required />
            <x-button type="submit" class="w-full">Register</x-button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Already registered?
            <a class="font-semibold text-blue-700 hover:text-blue-900" href="{{ route('login') }}">Login</a>
        </p>
    </section>
</div>
@endsection
