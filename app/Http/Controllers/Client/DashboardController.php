<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\{Server,Invoice,Transaction,Ticket,Announcement,Plan};

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $stats = [
            'total_servers' => Server::where('user_id', $user->id)->count(),
            'active_servers' => Server::where('user_id', $user->id)->where('status','active')->count(),
            'pending_invoices' => Invoice::where('user_id', $user->id)->where('status','unpaid')->count(),
            'open_tickets' => Ticket::where('user_id', $user->id)->where('status','open')->count(),
        ];

        $servers = Server::where('user_id', $user->id)->latest()->take(5)->get();
        $invoices = Invoice::where('user_id', $user->id)->latest()->take(5)->get();
        $transactions = Transaction::where('user_id', $user->id)->latest()->take(5)->get();
        $tickets = Ticket::where('user_id', $user->id)->latest()->take(5)->get();
        $announcements = Announcement::active()->pinned()->latest()->get();

        return view('client.dashboard', compact('stats','servers','invoices','transactions','tickets','announcements'));
    }
}
