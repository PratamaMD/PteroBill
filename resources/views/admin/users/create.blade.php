@extends('layouts.app')
@section('title', 'Create User - PteroBill')
@section('content')
<div class="page-title"><div><h1>Create User</h1></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.users.store') }}">@csrf
<div class="grid grid-2">
<div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-input" required></div>
<div class="form-group"><label class="form-label">Username</label><input type="text" name="username" class="form-input" required></div>
<div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-input" required></div>
<div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-input" required></div>
<div class="form-group"><label class="form-label">Role</label><select name="role_id" class="form-select">@foreach($roles as $role)<option value="{{ $role->id }}">{{ $role->name }}</option>@endforeach</select></div>
<div class="form-group"><label class="form-label">Balance</label><input type="number" name="balance" class="form-input" value="0" min="0"></div>
</div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="status" value="1" checked> Active</label></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">Create</button><a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a></div>
</form>
</div></div>
@endsection