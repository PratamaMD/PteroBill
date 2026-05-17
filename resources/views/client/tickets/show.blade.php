@extends('layouts.app')
@section('title', 'Ticket ' . $ticket->ticket_number . ' - PteroBill')
@section('content')
<div class="page-title"><div><h1>{{ $ticket->ticket_number }}</h1><p style="color:var(--gray);font-size:14px;">{{ $ticket->subject }}</p></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Conversation</h2></div><div class="card-body">
@foreach($ticket->replies as $reply)
<div style="padding:16px;border-bottom:1px solid var(--border);@if($reply->is_staff) background:rgba(14,165,233,0.05); @endif">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
<strong style="@if($reply->is_staff) color:var(--primary); @endif">{{ $reply->user->name ?? 'Unknown' }} @if($reply->is_staff)<span class="badge badge-primary">Staff</span>@endif</strong>
<span class="text-sm" style="color:var(--gray);">{{ $reply->created_at->diffForHumans() }}</span>
</div>
<p style="margin:0;">{{ $reply->message }}</p>
</div>
@endforeach
@if($ticket->status != 'closed')
<form method="POST" action="{{ route('client.tickets.reply', $ticket) }}" style="margin-top:16px;">@csrf
<div class="form-group"><textarea name="message" class="form-textarea" placeholder="Write a reply..." required></textarea></div>
<button type="submit" class="btn btn-primary"><i class="fas fa-reply"></i> Reply</button>
</form>
@endif
</div></div>
<div class="card"><div class="card-header"><h2>Ticket Info</h2></div><div class="card-body">
<p><strong>Status:</strong> @if($ticket->status == 'open')<span class="badge badge-success">Open</span>@elseif($ticket->status == 'in_progress')<span class="badge badge-info">In Progress</span>@elseif($ticket->status == 'resolved')<span class="badge badge-primary">Resolved</span>@else<span class="badge badge-secondary">Closed</span>@endif</p>
<p><strong>Priority:</strong> @if($ticket->priority == 'high')<span class="badge badge-danger">High</span>@elseif($ticket->priority == 'medium')<span class="badge badge-warning">Medium</span>@else<span class="badge badge-info">Low</span>@endif</p>
<p><strong>Category:</strong> {{ ucfirst($ticket->category) }}</p>
<p><strong>Created:</strong> {{ $ticket->created_at->format('d M Y H:i') }}</p>
</div></div>
</div>
@endsection