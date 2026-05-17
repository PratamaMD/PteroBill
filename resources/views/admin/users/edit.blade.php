@extends('layouts.app')
@section('title', 'Edit User - PteroBill')
@section('content')
<div class="page-title"><div><h1>Edit User: {{ $user->name }}</h1></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.users.update', $user) }}">@csrf @method('PUT')
<div class="grid grid-2">
<div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-input" value="{{ $user->name }}" required></div>
<div class="form-group"><label class="form-label">Username</label><input type="text" name="username" class="form-input" value="{{ $user->username }}" required></div>
<div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-input" value="{{ $user->email }}" required></div>
<div class="form-group"><label class="form-label">Password (leave blank to keep)</label><input type="password" name="password" class="form-input"></div>
<div class="form-group"><label class="form-label">Role</label><select name="role_id" class="form-select">@foreach($roles as $role)<option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>@endforeach</select></div>
<div class="form-group"><label class="form-label">Balance</label><input type="number" name="balance" class="form-input" value="{{ $user->balance }}" min="0"></div>
</div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="status" value="1" {{ $user->status ? 'checked' : '' }}> Active</label></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">Update</button><a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a></div>
</form>
</div></div>
@endsection