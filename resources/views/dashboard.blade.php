@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="topbar">
        <h1 style="margin:0;">Dashboard</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="secondary" style="margin-top:0;">Log out</button>
        </form>
    </div>

    <p class="muted">Signed in as {{ auth()->user()->email }}.</p>

    <p>
        Two-factor authentication:
        @if (auth()->user()->hasTwoFactorEnabled())
            <strong style="color:#065f46;">Enabled</strong>
        @else
            <strong style="color:#991b1b;">Disabled</strong>
        @endif
    </p>

    <a href="{{ route('two-factor.show') }}" class="btn">Manage two-factor authentication</a>
@endsection
