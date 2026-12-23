@extends('layouts.app')

@section('title', 'Training Institute')

@section('content')
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="max-w-3xl px-6 py-12 sm:px-10 sm:py-16">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Training Institute</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">A clearer view of your academic operations.</h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-slate-600">
                Manage courses and student records from one simple, organized workspace.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700">
                    Sign in
                </a>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50">
                    Create account
                </a>
            </div>
        </div>
    </section>
@endsection
