<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{User,Role,Server,ActivityLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name','like',"%$search%")
                  ->orWhere('username','like',"%$search%")
                  ->orWhere('email','like',"%$search%");
            });
        }
        if ($request->filled('role')) {
            $query->where('role_id', $request->role);
        }
        $users = $query->latest()->paginate(20);
        $roles = Role::all();
        return view('admin.users.index', compact('users','roles'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'balance' => 'nullable|numeric|min:0',
            'status' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['status'] = $request->boolean('status', true);
        $validated['language'] = $request->input('language', 'id');

        $user = User::create($validated);
        ActivityLog::log('user', 'user_created', 'User created: ' . $user->username);

        return redirect()->route('admin.users.index')->with('success', __('messages.user_created'));
    }

    public function show(User $user)
    {
        $user->load(['role','servers','invoices','transactions','tickets']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user','roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,'.$user->id,
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:8',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'balance' => 'nullable|numeric|min:0',
            'status' => 'boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
        $validated['status'] = $request->boolean('status', true);

        $user->update($validated);
        ActivityLog::log('user', 'user_updated', 'User updated: ' . $user->username);

        return redirect()->route('admin.users.index')->with('success', __('messages.user_updated'));
    }

    public function destroy(User $user)
    {
        if ($user->id === 1) {
            return back()->with('error', __('messages.cannot_delete_admin'));
        }
        $username = $user->username;
        $user->delete();
        ActivityLog::log('user', 'user_deleted', 'User deleted: ' . $username);
        return redirect()->route('admin.users.index')->with('success', __('messages.user_deleted'));
    }
}
