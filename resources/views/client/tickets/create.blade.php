@extends('layouts.app')
@section('title', 'New Ticket - PteroBill')
@section('content')
<div class="page-title"><div><h1>New Ticket</h1></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('client.tickets.store') }}">@csrf
<div class="form-group"><label class="form-label">Subject *</label><input type="text" name="subject" class="form-input" required placeholder="Brief description of your issue"></div>
<div class="form-group"><label class="form-label">Category</label><select name="category" class="form-select"><option value="general">General</option><option value="billing">Billing</option><option value="technical">Technical</option><option value="abuse">Abuse</option></select></div>
<div class="form-group"><label class="form-label">Priority</label><select name="priority" class="form-select"><option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option></select></div>
<div class="form-group"><label class="form-label">Message *</label><textarea name="message" class="form-textarea" rows="6" required placeholder="Describe your issue in detail..."></textarea></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">Submit Ticket</button><a href="{{ route('client.tickets.index') }}" class="btn btn-secondary">Cancel</a></div>
</form>
</div></div>
@endsection