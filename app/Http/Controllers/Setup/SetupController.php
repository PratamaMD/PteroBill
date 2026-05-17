<?php
namespace App\Http\Controllers\Setup;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SetupController extends Controller
{
    protected $setupFile;

    public function __construct()
    {
        $this->setupFile = base_path('.setup_completed');
    }

    public function index()
    {
        if (File::exists($this->setupFile)) {
            return redirect('/');
        }

        $requirements = $this->checkRequirements();
        return view('setup.welcome', compact('requirements'));
    }

    public function database(Request $request)
    {
        if (File::exists($this->setupFile)) {
            return redirect('/');
        }

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'db_host' => 'required|string|max:255',
                'db_port' => 'required|integer|min:1|max:65535',
                'db_database' => 'required|string|max:255',
                'db_username' => 'required|string|max:255',
                'db_password' => 'nullable|string',
            ]);

            // Test connection
            try {
                $pdo = new \PDO(
                    "mysql:host={$validated['db_host']};port={$validated['db_port']};dbname={$validated['db_database']}",
                    $validated['db_username'],
                    $validated['db_password'] ?? ''
                );
                $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            } catch (\PDOException $e) {
                return back()->withErrors(['connection' => __('messages.db_connection_failed') . ': ' . $e->getMessage()]);
            }

            // Update .env
            $this->updateEnv([
                'DB_HOST' => $validated['db_host'],
                'DB_PORT' => $validated['db_port'],
                'DB_DATABASE' => $validated['db_database'],
                'DB_USERNAME' => $validated['db_username'],
                'DB_PASSWORD' => $validated['db_password'] ?? '',
            ]);

            return redirect()->route('setup.app');
        }

        return view('setup.database');
    }

    public function app(Request $request)
    {
        if (File::exists($this->setupFile)) {
            return redirect('/');
        }

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'app_name' => 'required|string|max:255',
                'app_url' => 'required|url',
                'app_timezone' => 'required|string|max:50',
                'app_locale' => 'required|in:en,id',
            ]);

            $this->updateEnv([
                'APP_NAME' => $validated['app_name'],
                'APP_URL' => $validated['app_url'],
                'APP_TIMEZONE' => $validated['app_timezone'],
            ]);

            session()->put('setup_locale', $validated['app_locale']);

            return redirect()->route('setup.admin');
        }

        $timezones = timezone_identifiers_list();
        return view('setup.app', compact('timezones'));
    }

    public function admin(Request $request)
    {
        if (File::exists($this->setupFile)) {
            return redirect('/');
        }

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'admin_name' => 'required|string|max:255',
                'admin_username' => 'required|string|max:50|unique:users,username',
                'admin_email' => 'required|email|unique:users,email',
                'admin_password' => 'required|string|min:8|confirmed',
            ]);

            // Generate app key
            $appKey = 'base64:' . base64_encode(\Illuminate\Encryption\Encrypter::generateKey(config('app.cipher')));
            $this->updateEnv(['APP_KEY' => $appKey]);

            // Run migrations
            try {
                Artisan::call('migrate', ['--force' => true]);
            } catch (\Exception $e) {
                return back()->withErrors(['migrate' => __('messages.migration_failed') . ': ' . $e->getMessage()]);
            }

            // Create roles
            \App\Models\Role::insert([
                ['id' => 1, 'name' => 'Admin', 'slug' => 'admin', 'permissions' => json_encode(['*']), 'color' => '#ef4444', 'icon' => 'shield-alt', 'level' => 100, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['id' => 2, 'name' => 'Staff/Support', 'slug' => 'staff', 'permissions' => json_encode(['tickets.*','users.read','servers.read','invoices.read','transactions.read']), 'color' => '#3b82f6', 'icon' => 'headset', 'level' => 50, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['id' => 3, 'name' => 'Reseller', 'slug' => 'reseller', 'permissions' => json_encode(['servers.*','invoices.*','tickets.*']), 'color' => '#8b5cf6', 'icon' => 'store', 'level' => 25, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['id' => 4, 'name' => 'Client', 'slug' => 'client', 'permissions' => json_encode(['servers.read_own','invoices.read_own','tickets.read_own']), 'color' => '#10b981', 'icon' => 'user', 'level' => 10, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);

            // Create admin user
            \App\Models\User::create([
                'name' => $validated['admin_name'],
                'username' => $validated['admin_username'],
                'email' => $validated['admin_email'],
                'password' => \Illuminate\Support\Facades\Hash::make($validated['admin_password']),
                'role_id' => 1,
                'balance' => 0,
                'currency' => 'IDR',
                'timezone' => $request->input('app_timezone', 'Asia/Jakarta'),
                'language' => session('setup_locale', 'id'),
                'theme' => 'default',
                'status' => true,
            ]);

            // Seed default settings
            \App\Models\Setting::set('site_name', $validated['app_name'] ?? 'PteroBill', 'string', 'general');
            \App\Models\Setting::set('currency', 'IDR', 'string', 'general');
            \App\Models\Setting::set('timezone', $request->input('app_timezone', 'Asia/Jakarta'), 'string', 'general');
            \App\Models\Setting::set('language', session('setup_locale', 'id'), 'string', 'general');
            \App\Models\Setting::set('registration_enabled', true, 'boolean', 'general');
            \App\Models\Setting::set('email_verification', false, 'boolean', 'general');
            \App\Models\Setting::set('maintenance_mode', false, 'boolean', 'general');

            // Seed default payment
            \App\Models\Payment::create([
                'name' => 'QRIS (Pakasir)',
                'slug' => 'pakasir-qris',
                'description' => 'Pay with QRIS via Pakasir',
                'gateway' => 'pakasir',
                'fee_fixed' => 0,
                'fee_percent' => 0,
                'icon' => 'qrcode',
                'is_active' => true,
                'sort_order' => 1,
            ]);

            // Seed default theme
            \App\Models\Theme::create([
                'name' => 'Default',
                'slug' => 'default',
                'description' => 'Default PteroBill theme',
                'author' => 'PteroBill',
                'version' => '1.0',
                'is_active' => true,
                'is_default' => true,
            ]);

            // Create setup completed file
            File::put($this->setupFile, date('Y-m-d H:i:s'));

            return redirect()->route('login')->with('success', __('messages.setup_complete'));
        }

        return view('setup.admin');
    }

    protected function checkRequirements()
    {
        return [
            'php' => ['name' => 'PHP >= 8.1', 'status' => version_compare(PHP_VERSION, '8.1.0', '>=')],
            'pdo_mysql' => ['name' => 'PDO MySQL', 'status' => extension_loaded('pdo_mysql')],
            'mbstring' => ['name' => 'Mbstring', 'status' => extension_loaded('mbstring')],
            'openssl' => ['name' => 'OpenSSL', 'status' => extension_loaded('openssl')],
            'tokenizer' => ['name' => 'Tokenizer', 'status' => extension_loaded('tokenizer')],
            'xml' => ['name' => 'XML', 'status' => extension_loaded('xml')],
            'ctype' => ['name' => 'Ctype', 'status' => extension_loaded('ctype')],
            'json' => ['name' => 'JSON', 'status' => extension_loaded('json')],
            'bcmath' => ['name' => 'BCMath', 'status' => extension_loaded('bcmath')],
            'fileinfo' => ['name' => 'Fileinfo', 'status' => extension_loaded('fileinfo')],
            'writable' => ['name' => 'Storage Writable', 'status' => is_writable(storage_path())],
            'env_writable' => ['name' => '.env Writable', 'status' => is_writable(base_path('.env'))],
        ];
    }

    protected function updateEnv(array $data)
    {
        $envPath = base_path('.env');
        $content = File::get($envPath);

        foreach ($data as $key => $value) {
            $pattern = '/^' . preg_quote($key) . '=.*/m';
            $line = $key . '=' . $value;
            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, $line, $content);
            } else {
                $content .= PHP_EOL . $line;
            }
        }

        File::put($envPath, $content);

        // Reload env
        foreach ($data as $key => $value) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}
