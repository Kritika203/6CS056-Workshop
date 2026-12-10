@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Register</h1>
    @include('partials.errors')
    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <p><label for="name">Name</label><br>
        <input id="name" name="name" value="{{ old('name') }}" required></p>
        <p><label for="email">Email</label><br>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required></p>
        <p><label for="password">Password</label><br>
        <input id="password" name="password" type="password" required></p>
        <p><label for="password_confirmation">Confirm password</label><br>
        <input id="password_confirmation" name="password_confirmation" type="password" required></p>
        <button type="submit">Register</button>
    </form>
    <p><a href="{{ route('login') }}">Login</a></p>
@endsection
