<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\{Server,Plan};
use Modules\Pterodactyl\PterodactylModule;
use Illuminate\Http\Request;

class ServerController extends Controller
{
    protected $ptero;

    public function __construct()
    {
        $this->ptero = new PterodactylModule();
    }

    public function index()
    {
        $servers = Server::where('user_id', auth()->id())->latest()->paginate(10);
        return view('client.servers.index', compact('servers'));
    }

    public function show(Server $server)
    {
        $this->authorize('view', $server);
        $server->load(['plan','invoices']);
        return view('client.servers.show', compact('server'));
    }

    public function create()
    {
        $plans = Plan::where('status',true)->orderBy('sort_order')->get();
        return view('client.servers.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'name' => 'required|string|max:100|regex:/^[a-zA-Z0-9_-]+$/',
            'billing_cycle' => 'required|in:monthly,quarterly,semiannually,annually',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $user = auth()->user();

        $price = $plan->getPriceForCycle($validated['billing_cycle']);
        if ($user->balance < $price) {
            return back()->with('error', __('messages.insufficient_balance'));
        }

        $envVars = $request->except(['_token','plan_id','name','billing_cycle']);
        $result = $this->ptero->createServerForUser($user, $plan, $validated['name'], $envVars);

        if (isset($result['success'])) {
            $user->balance -= $price;
            $user->save();

            $result['server']->update([
                'billing_cycle' => $validated['billing_cycle'],
                'price' => $price,
                'expires_at' => match($validated['billing_cycle']) {
                    'monthly' => now()->addMonth(),
                    'quarterly' => now()->addMonths(3),
                    'semiannually' => now()->addMonths(6),
                    'annually' => now()->addYear(),
                },
            ]);

            return redirect()->route('client.servers.index')->with('success', __('messages.server_created'));
        }

        return back()->with('error', $result['message'] ?? __('messages.error'));
    }

    public function control(Request $request, Server $server)
    {
        $this->authorize('view', $server);
        $action = $request->input('action');

        return match($action) {
            'reinstall' => $this->handleReinstall($server),
            default => back()->with('error', __('messages.invalid_action')),
        };
    }

    protected function handleReinstall(Server $server)
    {
        $result = $this->ptero->getService()->reinstallServer($server->pterodactyl_id);
        if (!isset($result['error'])) {
            return back()->with('success', __('messages.server_reinstalling'));
        }
        return back()->with('error', $result['message'] ?? __('messages.error'));
    }
}
