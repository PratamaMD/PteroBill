<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{User,Server,Invoice,Transaction,Ticket,ActivityLog,Setting,Plan};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_servers' => Server::count(),
            'active_servers' => Server::where('status','active')->count(),
            'suspended_servers' => Server::where('is_suspended',true)->count(),
            'total_invoices' => Invoice::count(),
            'unpaid_invoices' => Invoice::where('status','unpaid')->count(),
            'total_revenue' => Transaction::where('status','completed')->sum('total'),
            'pending_transactions' => Transaction::where('status','pending')->count(),
            'open_tickets' => Ticket::where('status','open')->count(),
            'total_plans' => Plan::where('status',true)->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentInvoices = Invoice::with('user')->latest()->take(5)->get();
        $recentTransactions = Transaction::with('user')->latest()->take(5)->get();
        $recentTickets = Ticket::with('user')->where('status','open')->latest()->take(5)->get();
        $activityLogs = ActivityLog::with('user')->latest()->take(10)->get();

        $monthlyRevenue = Transaction::selectRaw('MONTH(created_at) as month, SUM(total) as revenue')
            ->where('status','completed')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('revenue','month')
            ->toArray();

        return view('admin.dashboard', compact('stats','recentUsers','recentInvoices','recentTransactions','recentTickets','activityLogs','monthlyRevenue'));
    }
}
