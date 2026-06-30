@extends('layouts.app')

@section('title', 'Two-Factor Authentication')

@section('content')
    <div class="topbar">
        <h1 style="margin:0;">Two-factor authentication</h1>
        <a href="{{ route('dashboard') }}" class="btn secondary" style="margin-top:0;">Back</a>
    </div>

    @if ($user->hasTwoFactorEnabled())
        {{-- 2FA is active --}}
        <p>Two-factor authentication is <strong style="color:#065f46;">enabled</strong> on your account.</p>

        <form method="POST" action="{{ route('two-factor.disable') }}"
              onsubmit="return confirm('Disable two-factor authentication?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="danger">Disable 2FA</button>
        </form>

    @elseif ($qrCodeSvg)
        {{-- Pending: secret generated, awaiting confirmation --}}
        <p class="muted">Scan this QR code with your authenticator app (Google Authenticator, Authy, 1Password, …), then enter the 6-digit code to confirm.</p>

        <div class="qr">{!! $qrCodeSvg !!}</div>

        <p class="muted">Can't scan? Enter this key manually:<br><code>{{ $user->two_factor_secret }}</code></p>

        <form method="POST" action="{{ route('two-factor.confirm') }}">
            @csrf
            <label for="one_time_password">Authentication code</label>
            <input id="one_time_password" type="text" name="one_time_password"
                   inputmode="numeric" autocomplete="one-time-code" required autofocus>
            <button type="submit">Confirm &amp; enable</button>
        </form>

    @else
        {{-- Not started --}}
        <p class="muted">Add an extra layer of security by requiring a one-time code from your authenticator app.</p>

        <form method="POST" action="{{ route('two-factor.enable') }}">
            @csrf
            <button type="submit">Enable 2FA</button>
        </form>
    @endif
@endsection
