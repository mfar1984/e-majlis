<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class SessionController extends Controller
{
    private const ATTEMPTS = 5;

    private const LOCK_SECONDS = 15 * 60;

    // Had kedua untuk satu alamat IP yang mencuba banyak e-mel.
    private const ATTEMPTS_PER_IP = 30;

    private const IP_LOCK_SECONDS = 60 * 60;

    public function create(): Response
    {
        return Inertia::render('Login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $email = Str::lower($credentials['email']);
        $limits = [
            'staff-login:'.sha1($email.'|'.$request->ip()) => [self::ATTEMPTS, self::LOCK_SECONDS],
            'staff-login-ip:'.sha1((string) $request->ip()) => [self::ATTEMPTS_PER_IP, self::IP_LOCK_SECONDS],
        ];

        foreach ($limits as $key => [$attempts]) {
            if (RateLimiter::tooManyAttempts($key, $attempts)) {
                throw $this->locked($key);
            }
        }

        $suspended = false;

        $signedIn = Auth::guard('staff')->attemptWhen(
            ['email' => $email, 'password' => $credentials['password']],
            function (Staff $staff) use (&$suspended) {
                $suspended = ! $staff->isActive();

                return ! $suspended;
            },
            $request->boolean('remember'),
        );

        if (! $signedIn) {
            Audit::security($suspended ? 'login_suspended' : 'login_failed', $email, status: 'bad');

            foreach ($limits as $key => [$attempts, $seconds]) {
                if (RateLimiter::hit($key, $seconds) >= $attempts) {
                    Audit::security('login_locked', $email, status: 'bad');

                    throw $this->locked($key);
                }
            }

            throw ValidationException::withMessages(['email' => __($suspended ? 'admin.login.suspended' : 'admin.login.failed')]);
        }

        RateLimiter::clear(array_key_first($limits));
        $request->session()->regenerate();
        Audit::security('login');

        return redirect()->intended(route('admin.overview'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Audit::security('logout');
        Auth::guard('staff')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Inertia::clearHistory();

        return redirect()->route('admin.login');
    }

    public function language(Request $request): RedirectResponse
    {
        $locale = $request->validate(['locale' => ['required', Rule::in(array_keys(config('admin.locales')))]])['locale'];

        $request->session()->put('admin_locale', $locale);
        $request->user('staff')?->update(['locale' => $locale]);

        return back();
    }

    private function locked(string $key): ValidationException
    {
        return ValidationException::withMessages([
            'email' => __('admin.login.locked', ['minutes' => max(1, (int) ceil(RateLimiter::availableIn($key) / 60))]),
        ])->status(429);
    }
}
