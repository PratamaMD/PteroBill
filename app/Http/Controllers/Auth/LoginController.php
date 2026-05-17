<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (auth()->check()) {
            return redirect()->route(auth()->user()->isAdmin() || auth()->user()->isStaff() ? 'admin.dashboard' : 'client.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $key = 'login.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => [__('messages.too_many_attempts')],
            ]);
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            $user = auth()->user();
            if (!$user->status) {
                Auth::logout();
                return back()->withErrors(['email' => __('messages.account_disabled')]);
            }

            app()->setLocale($user->language);
            session()->put('locale', $user->language);

            \App\Models\ActivityLog::log('auth', 'login', 'User logged in');

            if ($user->isAdmin() || $user->isStaff()) {
                return redirect()->intended(route('admin.dashboard'));
            }
            return redirect()->intended(route('client.dashboard'));
        }

        RateLimiter::hit($key);
        return back()->withErrors(['email' => __('messages.invalid_credentials')]);
    }

    public function logout(Request $request)
    {
        \App\Models\ActivityLog::log('auth', 'logout', 'User logged out');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
