@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>
    @include('partials.errors')
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <p><label for="email">Email</label><br>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required></p>
        <p><label for="password">Password</label><br>
        <input id="password" name="password" type="password" required></p>
        <button type="submit">Login</button>
    </form>
    <p><a href="{{ route('register') }}">Register</a></p>
@endsection
