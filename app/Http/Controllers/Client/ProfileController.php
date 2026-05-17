<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('client.profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required','string','max:50',Rule::unique('users')->ignore($user->id)],
            'email' => ['required','email',Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'timezone' => 'nullable|string|max:50',
            'language' => 'required|in:en,id',
            'theme' => 'nullable|string|max:20',
        ]);

        $user->update($validated);
        app()->setLocale($validated['language']);
        session()->put('locale', $validated['language']);

        return back()->with('success', __('messages.profile_updated'));
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => __('messages.current_password_incorrect')]);
        }

        $user->update(['password' => Hash::make($validated['password'])]);
        return back()->with('success', __('messages.password_updated'));
    }
}
