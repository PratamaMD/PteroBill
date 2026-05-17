<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\{Plan,Egg};

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::where('status',true)->with('egg')->orderBy('sort_order')->paginate(12);
        $featured = Plan::where('status',true)->where('is_featured',true)->with('egg')->take(3)->get();
        return view('client.plans.index', compact('plans','featured'));
    }

    public function show(Plan $plan)
    {
        $plan->load('egg');
        $eggVars = json_decode($plan->egg->variables ?? '[]', true);
        return view('client.plans.show', compact('plan','eggVars'));
    }
}
