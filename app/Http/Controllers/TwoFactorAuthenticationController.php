<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use PragmaRX\Google2FALaravel\Facade as Google2FA;
use PragmaRX\Google2FAQRCode\Exceptions\MissingQrCodeServiceException;

class TwoFactorAuthenticationController extends Controller
{
    /**
     * Show the two-factor setup page.
     * @throws MissingQrCodeServiceException
     */
    public function show(Request $request)
    {
        $user = $request->user();
        $qrCodeSvg = null;

        // A pending (unconfirmed) secret exists: render the QR code so the
        // user can scan it and confirm with a one-time password.
        if ($user->two_factor_secret && ! $user->hasTwoFactorEnabled()) {
            $qrCodeSvg = Google2FA::getQRCodeInline(
                config('app.name'),
                $user->email,
                $user->two_factor_secret,
            );
        }

        return view('two-factor.setup', [
            'user' => $user,
            'qrCodeSvg' => $qrCodeSvg,
        ]);
    }

    /**
     * Generate a fresh secret and begin enrollment.
     */
    public function enable(Request $request): RedirectResponse
    {
        $user = $request->user();

        $user->forceFill([
            'two_factor_secret' => Google2FA::generateSecretKey(),
            'two_factor_enabled' => false,
            'two_factor_confirmed_at' => null,
        ])->save();

        return redirect()->route('two-factor.show')
            ->with('status', 'Scan the QR code, then enter a code to finish enabling 2FA.');
    }

    /**
     * Confirm enrollment by verifying a one-time password.
     */
    public function confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'one_time_password' => ['required', 'string'],
        ]);

        $user = $request->user();

        if (! $user->two_factor_secret) {
            return redirect()->route('two-factor.show')
                ->withErrors(['one_time_password' => 'Start by generating a secret first.']);
        }

        $valid = Google2FA::verifyKey(
            $user->two_factor_secret,
            $request->input('one_time_password'),
        );

        if (! $valid) {
            throw ValidationException::withMessages([
                'one_time_password' => 'The code is invalid. Please try again.',
            ]);
        }

        $user->forceFill([
            'two_factor_enabled' => true,
            'two_factor_confirmed_at' => now(),
        ])->save();

        return redirect()->route('two-factor.show')
            ->with('status', 'Two-factor authentication is now enabled.');
    }

    /**
     * Disable two-factor authentication and clear the secret.
     */
    public function disable(Request $request): RedirectResponse
    {
        $request->user()->forceFill([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
            'two_factor_confirmed_at' => null,
        ])->save();

        return redirect()->route('two-factor.show')
            ->with('status', 'Two-factor authentication has been disabled.');
    }
}
