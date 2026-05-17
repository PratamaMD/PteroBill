@extends('layouts.app')
@section('title', 'Create Announcement - PteroBill')
@section('content')
<div class="page-title"><div><h1>Create Announcement</h1></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.announcements.store') }}">@csrf
<div class="form-group"><label class="form-label">Title *</label><input type="text" name="title" class="form-input" required></div>
<div class="form-group"><label class="form-label">Content *</label><textarea name="content" class="form-textarea" rows="5" required></textarea></div>
<div class="form-group"><label class="form-label">Type</label><select name="type" class="form-select"><option value="info">Info</option><option value="success">Success</option><option value="warning">Warning</option><option value="danger">Danger</option></select></div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="is_pinned" value="1"> Pin to top</label></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">Create</button><a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Cancel</a></div>
</form>
</div></div>
@endsection