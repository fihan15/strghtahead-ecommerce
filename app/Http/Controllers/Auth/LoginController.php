<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        // IP+email rate limiter provided by the ThrottlesLogins trait
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        $user = User::where('email', $request->email)->first();

        // Check database-level account lock
        if ($user && $user->isLocked()) {
            $this->incrementLoginAttempts($request);
            $seconds = (int) now()->diffInSeconds($user->locked_until, false);
            session()->flash('account_locked', true);
            throw ValidationException::withMessages([
                $this->username() => [trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => (int) ceil($seconds / 60),
                ])],
            ])->status(429);
        }

        if ($this->attemptLogin($request)) {
            if ($user) {
                DB::table('users')->where('id', $user->id)->update([
                    'login_attempts' => 0,
                    'locked_until'   => null,
                ]);
            }
            $this->clearLoginAttempts($request);
            return $this->sendLoginResponse($request);
        }

        // Atomic increment prevents concurrent requests from bypassing the counter
        if ($user) {
            DB::table('users')->where('id', $user->id)->increment('login_attempts');
            $user->refresh();

            if ($user->login_attempts >= User::MAX_LOGIN_ATTEMPTS) {
                $lockedUntil = now()->addMinutes(User::LOCKOUT_MINUTES);
                DB::table('users')->where('id', $user->id)->update(['locked_until' => $lockedUntil]);
                $seconds = (int) now()->diffInSeconds($lockedUntil, false);
                session()->flash('account_locked', true);
                $this->incrementLoginAttempts($request);
                throw ValidationException::withMessages([
                    $this->username() => [trans('auth.throttle', [
                        'seconds' => $seconds,
                        'minutes' => (int) ceil($seconds / 60),
                    ])],
                ])->status(429);
            }
        }

        $this->incrementLoginAttempts($request);
        return $this->sendFailedLoginResponse($request);
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        // Uniform message regardless of whether the email exists (prevents user enumeration)
        throw ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ]);
    }
}
