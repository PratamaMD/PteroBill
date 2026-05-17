@extends('layouts.app')
@section('title', 'Profile - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-user-circle"></i> Profile</h1></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Edit Profile</h2></div><div class="card-body">
<form method="POST" action="{{ route('client.profile.update') }}">@csrf
<div class="grid grid-2">
<div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-input" value="{{ $user->name }}" required></div>
<div class="form-group"><label class="form-label">Username</label><input type="text" name="username" class="form-input" value="{{ $user->username }}" required></div>
<div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-input" value="{{ $user->email }}" required></div>
<div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-input" value="{{ $user->phone }}" placeholder="+62..."></div>
<div class="form-group"><label class="form-label">Language</label><select name="language" class="form-select"><option value="id" {{ $user->language == 'id' ? 'selected' : '' }}>Indonesia</option><option value="en" {{ $user->language == 'en' ? 'selected' : '' }}>English</option></select></div>
<div class="form-group"><label class="form-label">Timezone</label><input type="text" name="timezone" class="form-input" value="{{ $user->timezone }}"></div>
</div>
<div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-textarea" rows="3">{{ $user->address }}</textarea></div>
<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
</form>
</div></div>
<div class="card"><div class="card-header"><h2>Change Password</h2></div><div class="card-body">
<form method="POST" action="{{ route('client.profile.password') }}">@csrf
<div class="form-group"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-input" required></div>
<div class="form-group"><label class="form-label">New Password</label><input type="password" name="password" class="form-input" required minlength="8"></div>
<div class="form-group"><label class="form-label">Confirm New Password</label><input type="password" name="password_confirmation" class="form-input" required></div>
<button type="submit" class="btn btn-warning"><i class="fas fa-key"></i> Update Password</button>
</form>
</div></div>
</div>
@endsection