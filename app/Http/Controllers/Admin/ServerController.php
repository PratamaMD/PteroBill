<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Server,User,Plan,Node};
use Modules\Pterodactyl\PterodactylModule;
use Illuminate\Http\Request;

class ServerController extends Controller
{
    protected $ptero;

    public function __construct()
    {
        $this->ptero = new PterodactylModule();
    }

    public function index(Request $request)
    {
        $query = Server::with(['user','plan','node']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name','like',"%$search%")
                  ->orWhere('identifier','like',"%$search%");
            });
        }
        $servers = $query->latest()->paginate(20);
        return view('admin.servers.index', compact('servers'));
    }

    public function show(Server $server)
    {
        $server->load(['user','plan','invoices','transactions']);
        return view('admin.servers.show', compact('server'));
    }

    public function suspend(Server $server)
    {
        $result = $this->ptero->suspendServer($server);
        if (isset($result['success'])) {
            return back()->with('success', __('messages.server_suspended'));
        }
        return back()->with('error', $result['message'] ?? __('messages.error'));
    }

    public function unsuspend(Server $server)
    {
        $result = $this->ptero->unsuspendServer($server);
        if (isset($result['success'])) {
            return back()->with('success', __('messages.server_unsuspended'));
        }
        return back()->with('error', $result['message'] ?? __('messages.error'));
    }

    public function destroy(Server $server)
    {
        $result = $this->ptero->deleteServer($server);
        if (isset($result['success'])) {
            return redirect()->route('admin.servers.index')->with('success', __('messages.server_deleted'));
        }
        return back()->with('error', $result['message'] ?? __('messages.error'));
    }
}
