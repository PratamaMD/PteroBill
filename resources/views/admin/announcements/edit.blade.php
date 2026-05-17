@extends('layouts.app')
@section('title', 'Edit Announcement - PteroBill')
@section('content')
<div class="page-title"><div><h1>Edit Announcement</h1></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.announcements.update', $announcement) }}">@csrf @method('PUT')
<div class="form-group"><label class="form-label">Title *</label><input type="text" name="title" class="form-input" value="{{ $announcement->title }}" required></div>
<div class="form-group"><label class="form-label">Content *</label><textarea name="content" class="form-textarea" rows="5" required>{{ $announcement->content }}</textarea></div>
<div class="form-group"><label class="form-label">Type</label><select name="type" class="form-select">@foreach(['info','success','warning','danger'] as $t)<option value="{{ $t }}" {{ $announcement->type == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>@endforeach</select></div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="is_pinned" value="1" {{ $announcement->is_pinned ? 'checked' : '' }}> Pin to top</label></div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="status" value="1" {{ $announcement->status ? 'checked' : '' }}> Active</label></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">Update</button><a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Cancel</a></div>
</form>
</div></div>
@endsection