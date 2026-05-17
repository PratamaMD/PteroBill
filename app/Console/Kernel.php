<?php
namespace App\Console;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Check server expiration and suspend overdue servers
        $schedule->call(function () {
            $servers = \App\Models\Server::where('expires_at', '<', now())->where('is_suspended', false)->get();
            $ptero = new \App\Services\PterodactylService();
            foreach ($servers as $server) {
                if ($server->auto_renew && $server->user->balance >= $server->price) {
                    $server->user->balance -= $server->price;
                    $server->user->save();
                    $server->update([
                        'expires_at' => match($server->billing_cycle) {
                            'monthly' => now()->addMonth(),
                            'quarterly' => now()->addMonths(3),
                            'semiannually' => now()->addMonths(6),
                            'annually' => now()->addYear(),
                            default => now()->addMonth(),
                        },
                    ]);
                } else {
                    if ($ptero->isConfigured()) {
                        $ptero->suspendServer($server->pterodactyl_id);
                    }
                    $server->update([
                        'status' => 'suspended',
                        'is_suspended' => true,
                        'suspended_at' => now(),
                        'suspension_reason' => 'Expired',
                    ]);
                }
            }
        })->daily();

        // Delete cancelled transactions older than 24 hours
        $schedule->call(function () {
            \App\Models\Transaction::where('status', 'cancelled')
                ->where('updated_at', '<', now()->subHours(24))
                ->delete();
        })->daily();

        // Sync Pterodactyl data
        $schedule->call(function () {
            $ptero = new \App\Services\PterodactylService();
            if ($ptero->isConfigured()) {
                $ptero->syncAll();
            }
        })->hourly();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
