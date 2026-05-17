<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\{Plan,Server,Invoice,InvoiceItem,Transaction};
use Modules\Pterodactyl\PterodactylModule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    protected $ptero;

    public function __construct()
    {
        $this->ptero = new PterodactylModule();
    }

    public function index()
    {
        $plans = Plan::where('status',true)->with('egg')->orderBy('sort_order')->paginate(12);
        return view('client.store.index', compact('plans'));
    }

    public function order(Plan $plan)
    {
        return view('client.store.order', compact('plan'));
    }

    public function checkout(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|regex:/^[a-zA-Z0-9_-]+$/',
            'billing_cycle' => 'required|in:monthly,quarterly,semiannually,annually',
        ]);

        $price = $plan->getPriceForCycle($validated['billing_cycle']);
        $user = auth()->user();

        return view('client.store.checkout', compact('plan','validated','price','user'));
    }
}
