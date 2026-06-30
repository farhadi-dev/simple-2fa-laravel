@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h1>Log in</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <label class="muted" style="font-weight:400;margin-top:14px;">
            <input type="checkbox" name="remember"> Remember me
        </label>

        <button type="submit">Log in</button>
    </form>

    <div class="links">
        Need an account? <a href="{{ route('register') }}">Register</a>
    </div>
@endsection
