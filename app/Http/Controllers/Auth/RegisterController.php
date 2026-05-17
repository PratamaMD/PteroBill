<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\{User,ActivityLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $registrationEnabled = \App\Models\Setting::get('registration_enabled', true);
        if (!$registrationEnabled) {
            return view('auth.register-closed');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $registrationEnabled = \App\Models\Setting::get('registration_enabled', true);
        if (!$registrationEnabled) {
            return back()->with('error', __('messages.registration_closed'));
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users|regex:/^[a-zA-Z0-9_-]+$/',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'agree_terms' => 'required|accepted',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => 4,
            'balance' => 0,
            'currency' => 'IDR',
            'timezone' => 'Asia/Jakarta',
            'language' => 'id',
            'theme' => 'default',
            'status' => true,
        ]);

        event(new Registered($user));
        ActivityLog::log('auth', 'register', 'New user registered: ' . $user->username);

        auth()->login($user);
        return redirect()->route('client.dashboard')->with('success', __('messages.registration_success'));
    }
}
