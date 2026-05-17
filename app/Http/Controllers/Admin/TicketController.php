<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Ticket,TicketReply,User};
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with('user');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        $tickets = $query->latest()->paginate(20);
        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user','replies.user','assigned']);
        return view('admin.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $validated = $request->validate(['message' => 'required|string']);
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $validated['message'],
            'is_staff' => true,
        ]);
        $ticket->update(['status' => 'in_progress', 'assigned_to' => auth()->id()]);
        return back()->with('success', __('messages.reply_added'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate(['status' => 'required|in:open,in_progress,resolved,closed']);
        $update = ['status' => $validated['status']];
        if ($validated['status'] === 'closed') {
            $update['closed_at'] = now();
            $update['closed_by'] = auth()->id();
        }
        $ticket->update($update);
        return back()->with('success', __('messages.ticket_updated'));
    }

    public function assign(Request $request, Ticket $ticket)
    {
        $validated = $request->validate(['assigned_to' => 'required|exists:users,id']);
        $ticket->update($validated);
        return back()->with('success', __('messages.ticket_assigned'));
    }
}
