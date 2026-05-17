@extends('layouts.app')
@section('title', 'Ticket ' . $ticket->ticket_number . ' - PteroBill')
@section('content')
<div class="page-title"><div><h1>{{ $ticket->ticket_number }}</h1><p style="color:var(--gray);font-size:14px;">{{ $ticket->subject }}</p></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Replies</h2></div><div class="card-body">
@foreach($ticket->replies as $reply)
<div style="padding:16px;border-bottom:1px solid var(--border);@if($reply->is_staff) background:rgba(14,165,233,0.05); @endif">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
<strong style="@if($reply->is_staff) color:var(--primary); @endif">{{ $reply->user->name ?? 'Unknown' }} @if($reply->is_staff)<span class="badge badge-primary">Staff</span>@endif</strong>
<span class="text-sm" style="color:var(--gray);">{{ $reply->created_at->diffForHumans() }}</span>
</div>
<p style="margin:0;">{{ $reply->message }}</p>
</div>
@endforeach
<form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}" style="margin-top:16px;">@csrf
<div class="form-group"><textarea name="message" class="form-textarea" placeholder="Write a reply..." required></textarea></div>
<button type="submit" class="btn btn-primary"><i class="fas fa-reply"></i> Reply</button>
</form>
</div></div>
<div class="card"><div class="card-header"><h2>Actions</h2></div><div class="card-body">
<form method="POST" action="{{ route('admin.tickets.status', $ticket) }}">@csrf
<div class="form-group"><label class="form-label">Status</label><select name="status" class="form-select"><option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option><option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>In Progress</option><option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option><option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option></select></div>
<button type="submit" class="btn btn-primary">Update</button>
</form>
</div></div>
</div>
@endsection