<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckSetup;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\SetTheme;

Route::middleware([CheckSetup::class])->group(function () {

    // Setup routes
    Route::prefix('setup')->name('setup.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Setup\SetupController::class, 'index'])->name('index');
        Route::match(['get', 'post'], '/database', [\App\Http\Controllers\Setup\SetupController::class, 'database'])->name('database');
        Route::match(['get', 'post'], '/app', [\App\Http\Controllers\Setup\SetupController::class, 'app'])->name('app');
        Route::match(['get', 'post'], '/admin', [\App\Http\Controllers\Setup\SetupController::class, 'admin'])->name('admin');
    });

    // Auth routes
    Route::middleware([SetLocale::class, SetTheme::class])->group(function () {
        Route::get('login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
        Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
        Route::get('register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);
        Route::get('forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
    });

    // Authenticated routes
    Route::middleware(['auth', SetLocale::class, SetTheme::class])->group(function () {

        // Admin routes
        Route::prefix('admin')->name('admin.')->middleware([CheckRole::class . ':1,2'])->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

            // Users
            Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

            // Servers
            Route::get('servers', [\App\Http\Controllers\Admin\ServerController::class, 'index'])->name('servers.index');
            Route::get('servers/{server}', [\App\Http\Controllers\Admin\ServerController::class, 'show'])->name('servers.show');
            Route::post('servers/{server}/suspend', [\App\Http\Controllers\Admin\ServerController::class, 'suspend'])->name('servers.suspend');
            Route::post('servers/{server}/unsuspend', [\App\Http\Controllers\Admin\ServerController::class, 'unsuspend'])->name('servers.unsuspend');
            Route::delete('servers/{server}', [\App\Http\Controllers\Admin\ServerController::class, 'destroy'])->name('servers.destroy');

            // Plans
            Route::resource('plans', \App\Http\Controllers\Admin\PlanController::class);

            // Invoices
            Route::get('invoices', [\App\Http\Controllers\Admin\InvoiceController::class, 'index'])->name('invoices.index');
            Route::get('invoices/{invoice}', [\App\Http\Controllers\Admin\InvoiceController::class, 'show'])->name('invoices.show');
            Route::post('invoices/{invoice}/status', [\App\Http\Controllers\Admin\InvoiceController::class, 'updateStatus'])->name('invoices.status');

            // Transactions
            Route::get('transactions', [\App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('transactions.index');
            Route::get('transactions/{transaction}', [\App\Http\Controllers\Admin\TransactionController::class, 'show'])->name('transactions.show');

            // Tickets
            Route::get('tickets', [\App\Http\Controllers\Admin\TicketController::class, 'index'])->name('tickets.index');
            Route::get('tickets/{ticket}', [\App\Http\Controllers\Admin\TicketController::class, 'show'])->name('tickets.show');
            Route::post('tickets/{ticket}/reply', [\App\Http\Controllers\Admin\TicketController::class, 'reply'])->name('tickets.reply');
            Route::post('tickets/{ticket}/status', [\App\Http\Controllers\Admin\TicketController::class, 'updateStatus'])->name('tickets.status');
            Route::post('tickets/{ticket}/assign', [\App\Http\Controllers\Admin\TicketController::class, 'assign'])->name('tickets.assign');

            // Settings
            Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
            Route::post('settings/general', [\App\Http\Controllers\Admin\SettingController::class, 'updateGeneral'])->name('settings.general');
            Route::post('settings/pterodactyl', [\App\Http\Controllers\Admin\SettingController::class, 'updatePterodactyl'])->name('settings.pterodactyl');
            Route::post('settings/pakasir', [\App\Http\Controllers\Admin\SettingController::class, 'updatePakasir'])->name('settings.pakasir');
            Route::post('settings/sync-pterodactyl', [\App\Http\Controllers\Admin\SettingController::class, 'syncPterodactyl'])->name('settings.sync-pterodactyl');
            Route::post('settings/themes', [\App\Http\Controllers\Admin\SettingController::class, 'storeTheme'])->name('settings.themes.store');
            Route::post('settings/themes/{theme}/activate', [\App\Http\Controllers\Admin\SettingController::class, 'activateTheme'])->name('settings.themes.activate');
            Route::post('settings/payments', [\App\Http\Controllers\Admin\SettingController::class, 'storePayment'])->name('settings.payments.store');

            // Announcements
            Route::resource('announcements', \App\Http\Controllers\Admin\AnnouncementController::class);

            // Coupons
            Route::resource('coupons', \App\Http\Controllers\Admin\CouponController::class);
        });

        // Client routes
        Route::prefix('client')->name('client.')->middleware([CheckRole::class . ':1,2,3,4'])->group(function () {
            Route::get('/', [\App\Http\Controllers\Client\DashboardController::class, 'index'])->name('dashboard');

            // Servers
            Route::get('servers', [\App\Http\Controllers\Client\ServerController::class, 'index'])->name('servers.index');
            Route::get('servers/create', [\App\Http\Controllers\Client\ServerController::class, 'create'])->name('servers.create');
            Route::post('servers', [\App\Http\Controllers\Client\ServerController::class, 'store'])->name('servers.store');
            Route::get('servers/{server}', [\App\Http\Controllers\Client\ServerController::class, 'show'])->name('servers.show');
            Route::post('servers/{server}/control', [\App\Http\Controllers\Client\ServerController::class, 'control'])->name('servers.control');

            // Plans
            Route::get('plans', [\App\Http\Controllers\Client\PlanController::class, 'index'])->name('plans.index');
            Route::get('plans/{plan}', [\App\Http\Controllers\Client\PlanController::class, 'show'])->name('plans.show');

            // Store
            Route::get('store', [\App\Http\Controllers\Client\StoreController::class, 'index'])->name('store.index');
            Route::get('store/{plan}/order', [\App\Http\Controllers\Client\StoreController::class, 'order'])->name('store.order');
            Route::post('store/{plan}/checkout', [\App\Http\Controllers\Client\StoreController::class, 'checkout'])->name('store.checkout');

            // Invoices
            Route::get('invoices', [\App\Http\Controllers\Client\InvoiceController::class, 'index'])->name('invoices.index');
            Route::get('invoices/{invoice}', [\App\Http\Controllers\Client\InvoiceController::class, 'show'])->name('invoices.show');

            // Transactions
            Route::get('transactions', [\App\Http\Controllers\Client\TransactionController::class, 'index'])->name('transactions.index');
            Route::get('transactions/{transaction}', [\App\Http\Controllers\Client\TransactionController::class, 'show'])->name('transactions.show');

            // Deposits
            Route::get('deposits', [\App\Http\Controllers\Client\DepositController::class, 'index'])->name('deposits.index');
            Route::get('deposits/create', [\App\Http\Controllers\Client\DepositController::class, 'create'])->name('deposits.create');
            Route::post('deposits', [\App\Http\Controllers\Client\DepositController::class, 'store'])->name('deposits.store');
            Route::get('deposits/{transaction}/payment', [\App\Http\Controllers\Client\DepositController::class, 'payment'])->name('deposits.payment');
            Route::get('deposits/{transaction}/status', [\App\Http\Controllers\Client\DepositController::class, 'checkStatus'])->name('deposits.status');

            // Payments
            Route::post('invoices/{invoice}/pay', [\App\Http\Controllers\Client\PaymentController::class, 'payInvoice'])->name('payments.pay');
            Route::get('payments/{transaction}/process', [\App\Http\Controllers\Client\PaymentController::class, 'process'])->name('payment.process');
            Route::get('payments/{transaction}/status', [\App\Http\Controllers\Client\PaymentController::class, 'checkStatus'])->name('payment.status');
            Route::get('payments/history', [\App\Http\Controllers\Client\PaymentController::class, 'history'])->name('payments.history');

            // Tickets
            Route::get('tickets', [\App\Http\Controllers\Client\TicketController::class, 'index'])->name('tickets.index');
            Route::get('tickets/create', [\App\Http\Controllers\Client\TicketController::class, 'create'])->name('tickets.create');
            Route::post('tickets', [\App\Http\Controllers\Client\TicketController::class, 'store'])->name('tickets.store');
            Route::get('tickets/{ticket}', [\App\Http\Controllers\Client\TicketController::class, 'show'])->name('tickets.show');
            Route::post('tickets/{ticket}/reply', [\App\Http\Controllers\Client\TicketController::class, 'reply'])->name('tickets.reply');

            // Profile
            Route::get('profile', [\App\Http\Controllers\Client\ProfileController::class, 'show'])->name('profile');
            Route::post('profile', [\App\Http\Controllers\Client\ProfileController::class, 'update'])->name('profile.update');
            Route::post('profile/password', [\App\Http\Controllers\Client\ProfileController::class, 'updatePassword'])->name('profile.password');
        });

        // Webhook route (public)
        Route::post('webhook/pakasir', function (\Illuminate\Http\Request $request) {
            $pakasir = new \Modules\Payments\Pakasir\PakasirService();
            $result = $pakasir->handleWebhook($request->all());
            return response()->json($result);
        })->name('webhook.pakasir');

        // Home
        Route::get('/', function () {
            if (auth()->check()) {
                $user = auth()->user();
                if ($user->isAdmin() || $user->isStaff()) {
                    return redirect()->route('admin.dashboard');
                }
                return redirect()->route('client.dashboard');
            }
            return view('welcome');
        })->name('home');

        // Language switcher
        Route::get('lang/{locale}', function ($locale) {
            if (in_array($locale, ['en', 'id'])) {
                session()->put('locale', $locale);
                if (auth()->check()) {
                    auth()->user()->update(['language' => $locale]);
                }
            }
            return back();
        })->name('lang.switch');
    });
});

// Fallback for 404
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});