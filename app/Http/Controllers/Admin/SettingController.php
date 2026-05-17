<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Setting,PterodactylSetting,Theme,Payment};
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $general = Setting::where('group','general')->get()->keyBy('key');
        $pterodactyl = PterodactylSetting::first();
        $pakasir = [
            'api_key' => Setting::get('pakasir_api_key',''),
            'project' => Setting::get('pakasir_project',''),
        ];
        $themes = Theme::all();
        $payments = Payment::all();
        return view('admin.settings.index', compact('general','pterodactyl','pakasir','themes','payments'));
    }

    public function updateGeneral(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string',
            'site_logo' => 'nullable|string',
            'site_favicon' => 'nullable|string',
            'currency' => 'required|string|size:3',
            'timezone' => 'required|string|max:50',
            'language' => 'required|in:en,id',
            'registration_enabled' => 'boolean',
            'email_verification' => 'boolean',
            'maintenance_mode' => 'boolean',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, is_bool($value) ? 'boolean' : 'string', 'general');
        }

        return back()->with('success', __('messages.settings_updated'));
    }

    public function updatePterodactyl(Request $request)
    {
        $validated = $request->validate([
            'panel_url' => 'required|url',
            'api_key' => 'required|string',
            'client_api_key' => 'nullable|string',
            'ssl_verify' => 'boolean',
            'timeout' => 'required|integer|min:5|max:120',
            'connect_timeout' => 'required|integer|min:1|max:60',
        ]);

        $validated['ssl_verify'] = $request->boolean('ssl_verify', true);
        $validated['status'] = true;

        PterodactylSetting::updateOrCreate(['id' => 1], $validated);
        return back()->with('success', __('messages.pterodactyl_updated'));
    }

    public function updatePakasir(Request $request)
    {
        $validated = $request->validate([
            'pakasir_api_key' => 'required|string',
            'pakasir_project' => 'required|string',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value, 'string', 'payment');
        }

        return back()->with('success', __('messages.pakasir_updated'));
    }

    public function syncPterodactyl()
    {
        $ptero = new \App\Services\PterodactylService();
        if (!$ptero->isConfigured()) {
            return back()->with('error', __('messages.pterodactyl_not_configured'));
        }

        $results = $ptero->syncAll();
        return back()->with('success', __('messages.sync_complete') . ': ' . json_encode($results));
    }

    public function storeTheme(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:50|unique:themes',
            'description' => 'nullable|string',
            'css' => 'nullable|string',
        ]);

        Theme::create($validated);
        return back()->with('success', __('messages.theme_created'));
    }

    public function activateTheme(Theme $theme)
    {
        Theme::where('is_active',true)->update(['is_active' => false]);
        $theme->update(['is_active' => true]);
        return back()->with('success', __('messages.theme_activated'));
    }

    public function storePayment(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:50|unique:payments',
            'gateway' => 'required|string|max:50',
            'fee_fixed' => 'nullable|numeric|min:0',
            'fee_percent' => 'nullable|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        Payment::create($validated);
        return back()->with('success', __('messages.payment_created'));
    }
}
