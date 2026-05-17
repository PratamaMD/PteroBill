<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\{Ticket,TicketReply};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', auth()->id())->latest()->paginate(10);
        return view('client.tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('client.tickets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'category' => 'required|in:general,billing,technical,abuse',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['ticket_number'] = 'TKT-' . strtoupper(Str::random(8));
        $validated['status'] = 'open';

        $ticket = Ticket::create($validated);
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $validated['message'],
            'is_staff' => false,
        ]);

        return redirect()->route('client.tickets.index')->with('success', __('messages.ticket_created'));
    }

    public function show(Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        $ticket->load(['replies.user','assigned']);
        return view('client.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        $validated = $request->validate(['message' => 'required|string']);
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $validated['message'],
            'is_staff' => false,
        ]);
        return back()->with('success', __('messages.reply_added'));
    }
}
