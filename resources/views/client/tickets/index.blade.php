@extends('layouts.app')
@section('title', 'Tickets - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-headset"></i> Tickets</h1></div><div class="page-title-actions"><a href="{{ route('client.tickets.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Ticket</a></div></div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>Ticket #</th><th>Subject</th><th>Priority</th><th>Status</th><th>Last Update</th><th>Actions</th></tr></thead>
<tbody>@forelse($tickets as $ticket)<tr>
<td>{{ $ticket->ticket_number }}</td>
<td>{{ Str::limit($ticket->subject, 35) }}</td>
<td>@if($ticket->priority == 'high')<span class="badge badge-danger">High</span>@elseif($ticket->priority == 'medium')<span class="badge badge-warning">Medium</span>@else<span class="badge badge-info">Low</span>@endif</td>
<td>@if($ticket->status == 'open')<span class="badge badge-success">Open</span>@elseif($ticket->status == 'in_progress')<span class="badge badge-info">In Progress</span>@elseif($ticket->status == 'resolved')<span class="badge badge-primary">Resolved</span>@else<span class="badge badge-secondary">Closed</span>@endif</td>
<td>{{ $ticket->updated_at->diffForHumans() }}</td>
<td><a href="{{ route('client.tickets.show', $ticket) }}" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a></td>
</tr>@empty<tr><td colspan="6" class="text-center" style="padding:40px;color:var(--gray);"><div class="empty-state"><p>No tickets yet</p><a href="{{ route('client.tickets.create') }}" class="btn btn-primary btn-sm">Create Ticket</a></div></td></tr>@endforelse</tbody>
</table></div>
{{ $tickets->links() }}
</div></div>
@endsection