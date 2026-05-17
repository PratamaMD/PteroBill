@extends('layouts.app')
@section('title', 'Users - PteroBill')
@section('content')
<div class="page-title">
    <div><h1><i class="fas fa-users"></i> Users</h1></div>
    <div class="page-title-actions">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Create</a>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <form method="GET" style="display:flex;gap:8px;">
            <input type="text" name="search" class="form-input" placeholder="Search..." value="{{ request('search') }}" style="width:250px;">
            <button type="submit" class="btn btn-sm btn-secondary"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Balance</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td><div style="display:flex;align-items:center;gap:10px;"><img src="{{ $user->avatar ?? asset('assets/images/pterobill_favicon.png') }}" style="width:32px;height:32px;border-radius:8px;"><div><div class="font-bold">{{ $user->name }}</div></div></div></td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge" style="background:{{ $user->role->color ?? '#ccc' }}20;color:{{ $user->role->color ?? '#666' }};">{{ $user->role->name ?? 'N/A' }}</span></td>
                        <td>{{ $user->formatted_balance }}</td>
                        <td>@if($user->status)<span class="badge badge-success">Active</span>@else<span class="badge badge-danger">Inactive</span>@endif</td>
                        <td><div style="display:flex;gap:6px;"><a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>@if($user->id !== 1)<form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete?');" style="display:inline;">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form>@endif</div></td>
                    </tr>
                    @empty<tr><td colspan="7" class="text-center" style="padding:40px;color:var(--gray);">No data</td></tr>@endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</div>
@endsection