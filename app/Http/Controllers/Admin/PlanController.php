<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Plan,Egg,Nest,Node};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::with(['egg','nest'])->latest()->paginate(20);
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        $eggs = Egg::where('status',true)->get();
        $nests = Nest::where('status',true)->get();
        $nodes = Node::all();
        return view('admin.plans.create', compact('eggs','nests','nodes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'egg_id' => 'required|exists:eggs,pterodactyl_id',
            'nest_id' => 'required|exists:nests,pterodactyl_id',
            'node_id' => 'nullable|exists:nodes,id',
            'cpu_limit' => 'required|integer|min:0',
            'memory' => 'required|integer|min:128',
            'disk' => 'required|integer|min:512',
            'swap' => 'nullable|integer|min:0',
            'io' => 'nullable|integer|min:10|max:1000',
            'databases' => 'nullable|integer|min:0',
            'allocations' => 'nullable|integer|min:1',
            'backups' => 'nullable|integer|min:0',
            'price_monthly' => 'required|numeric|min:0',
            'price_quarterly' => 'nullable|numeric|min:0',
            'price_semiannually' => 'nullable|numeric|min:0',
            'price_annually' => 'nullable|numeric|min:0',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer',
            'status' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured', false);
        $validated['status'] = $request->boolean('status', true);
        $validated['currency'] = 'IDR';

        Plan::create($validated);
        return redirect()->route('admin.plans.index')->with('success', __('messages.plan_created'));
    }

    public function edit(Plan $plan)
    {
        $eggs = Egg::where('status',true)->get();
        $nests = Nest::where('status',true)->get();
        $nodes = Node::all();
        return view('admin.plans.edit', compact('plan','eggs','nests','nodes'));
    }

    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'egg_id' => 'required|exists:eggs,pterodactyl_id',
            'nest_id' => 'required|exists:nests,pterodactyl_id',
            'node_id' => 'nullable|exists:nodes,id',
            'cpu_limit' => 'required|integer|min:0',
            'memory' => 'required|integer|min:128',
            'disk' => 'required|integer|min:512',
            'swap' => 'nullable|integer|min:0',
            'io' => 'nullable|integer|min:10|max:1000',
            'databases' => 'nullable|integer|min:0',
            'allocations' => 'nullable|integer|min:1',
            'backups' => 'nullable|integer|min:0',
            'price_monthly' => 'required|numeric|min:0',
            'price_quarterly' => 'nullable|numeric|min:0',
            'price_semiannually' => 'nullable|numeric|min:0',
            'price_annually' => 'nullable|numeric|min:0',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer',
            'status' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured', false);
        $validated['status'] = $request->boolean('status', true);

        $plan->update($validated);
        return redirect()->route('admin.plans.index')->with('success', __('messages.plan_updated'));
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return redirect()->route('admin.plans.index')->with('success', __('messages.plan_deleted'));
    }
}
