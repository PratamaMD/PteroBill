<?php

namespace Modules\Pterodactyl;

use App\Models\PterodactylSetting;
use App\Services\PterodactylService;

class PterodactylModule
{
    protected $service;

    public function __construct()
    {
        $this->service = new PterodactylService();
    }

    public function isConnected()
    {
        return $this->service->isConfigured();
    }

    public function getConnectionStatus()
    {
        if (!$this->isConnected()) {
            return [
                'connected' => false,
                'message' => 'Pterodactyl panel is not configured',
            ];
        }

        try {
            $response = $this->service->getUsers(1);
            if (isset($response['data'])) {
                return [
                    'connected' => true,
                    'message' => 'Connected to Pterodactyl panel',
                    'version' => $response['meta']['version'] ?? 'Unknown',
                ];
            }
            return [
                'connected' => false,
                'message' => $response['message'] ?? 'Connection failed',
            ];
        } catch (\Exception $e) {
            return [
                'connected' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function syncAll()
    {
        if (!$this->isConnected()) {
            return ['error' => true, 'message' => 'Pterodactyl is not configured'];
        }

        return $this->service->syncAll();
    }

    public function createServerForUser($user, $plan, $serverName, $environmentVars = [])
    {
        if (!$this->isConnected()) {
            return ['error' => true, 'message' => 'Pterodactyl is not configured'];
        }

        try {
            // Ensure user exists in Pterodactyl
            $pteroUser = $this->ensureUserInPterodactyl($user);
            if (isset($pteroUser['error'])) {
                return $pteroUser;
            }

            $pteroUserId = $pteroUser['id'] ?? $user->pterodactyl_id;

            // Get available allocation from node
            $allocations = $this->service->getNodeAllocations($plan->node_id ?? 1);
            $allocationId = null;
            if (isset($allocations['data'])) {
                foreach ($allocations['data'] as $alloc) {
                    $attr = $alloc['attributes'];
                    if (!$attr['assigned']) {
                        $allocationId = $attr['id'];
                        break;
                    }
                }
            }

            if (!$allocationId) {
                return ['error' => true, 'message' => 'No available allocations found'];
            }

            $egg = \App\Models\Egg::where('pterodactyl_id', $plan->egg_id)->first();
            if (!$egg) {
                return ['error' => true, 'message' => 'Egg not found'];
            }

            $dockerImages = json_decode($egg->docker_images, true);
            $dockerImage = is_array($dockerImages) ? array_values($dockerImages)[0] ?? 'ghcr.io/pterodactyl/yolks:java_17' : 'ghcr.io/pterodactyl/yolks:java_17';

            $envVars = [];
            $eggVars = json_decode($egg->variables, true);
            if (is_array($eggVars)) {
                foreach ($eggVars as $var) {
                    $attr = $var['attributes'] ?? $var;
                    $envVars[$attr['env_variable']] = $environmentVars[$attr['env_variable']] ?? ($attr['default_value'] ?? '');
                }
            }

            $serverData = [
                'name' => $serverName,
                'user_id' => $pteroUserId,
                'egg_id' => $plan->egg_id,
                'docker_image' => $dockerImage,
                'startup' => $egg->startup_cmd,
                'memory' => $plan->memory,
                'swap' => $plan->swap,
                'disk' => $plan->disk,
                'io' => $plan->io,
                'cpu' => $plan->cpu_limit,
                'databases' => $plan->databases,
                'allocations' => 1,
                'backups' => $plan->backups,
                'allocation_id' => $allocationId,
                'environment' => $envVars,
            ];

            $result = $this->service->createServer($serverData);

            if (isset($result['attributes'])) {
                $attrs = $result['attributes'];
                
                // Save server to local database
                $server = \App\Models\Server::create([
                    'pterodactyl_id' => $attrs['id'],
                    'uuid' => $attrs['uuid'],
                    'uuid_short' => $attrs['identifier'] ?? substr($attrs['uuid'], 0, 8),
                    'name' => $attrs['name'],
                    'description' => $attrs['description'] ?? '',
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'node_id' => $attrs['node'] ?? $plan->node_id,
                    'egg_id' => $plan->egg_id,
                    'nest_id' => $plan->nest_id,
                    'cpu_limit' => $plan->cpu_limit,
                    'memory' => $plan->memory,
                    'disk' => $plan->disk,
                    'swap' => $plan->swap,
                    'io' => $plan->io,
                    'databases' => $plan->databases,
                    'allocations' => 1,
                    'backups' => $plan->backups,
                    'status' => 'active',
                    'billing_cycle' => 'monthly',
                    'price' => $plan->price_monthly,
                    'currency' => $plan->currency,
                    'auto_renew' => true,
                    'expires_at' => now()->addMonth(),
                    'identifier' => $attrs['identifier'] ?? uniqid('SRV'),
                ]);

                // Create invoice for first month
                $invoice = \App\Models\Invoice::create([
                    'invoice_number' => 'INV-' . strtoupper(uniqid()),
                    'user_id' => $user->id,
                    'server_id' => $server->id,
                    'description' => 'Server ' . $serverName . ' - Monthly',
                    'subtotal' => $plan->price_monthly,
                    'total' => $plan->price_monthly,
                    'due_amount' => $plan->price_monthly,
                    'currency' => $plan->currency,
                    'status' => 'unpaid',
                    'due_date' => now()->addDays(7),
                ]);

                $invoice->items()->create([
                    'description' => 'Server ' . $serverName . ' (' . $plan->name . ')',
                    'quantity' => 1,
                    'unit_price' => $plan->price_monthly,
                    'total' => $plan->price_monthly,
                    'type' => 'service',
                ]);

                // Update user pterodactyl info
                $user->update([
                    'pterodactyl_id' => $pteroUserId,
                    'pterodactyl_uuid' => $pteroUser['uuid'] ?? null,
                ]);

                \App\Models\ActivityLog::log('server', 'server_created', 
                    'Server created: ' . $serverName, ['server_id' => $server->id, 'pterodactyl_id' => $attrs['id']]);

                return [
                    'success' => true,
                    'server' => $server,
                    'invoice' => $invoice,
                    'pterodactyl_data' => $attrs,
                ];
            }

            return ['error' => true, 'message' => 'Failed to create server', 'response' => $result];
        } catch (\Exception $e) {
            Log::error('Pterodactyl Create Server Error', ['message' => $e->getMessage()]);
            return ['error' => true, 'message' => $e->getMessage()];
        }
    }

    protected function ensureUserInPterodactyl($user)
    {
        if ($user->pterodactyl_id) {
            $existing = $this->service->getUser($user->pterodactyl_id);
            if (!isset($existing['error'])) {
                return $existing['attributes'] ?? ['id' => $user->pterodactyl_id];
            }
        }

        $password = \Str::random(16);
        $result = $this->service->createUser([
            'email' => $user->email,
            'username' => $user->username,
            'name' => $user->name,
            'password' => $password,
        ]);

        if (isset($result['attributes'])) {
            $user->update([
                'pterodactyl_id' => $result['attributes']['id'],
                'pterodactyl_uuid' => $result['attributes']['uuid'],
            ]);
            return $result['attributes'];
        }

        // Try to find existing user
        try {
            $users = $this->service->getUsers(1);
            if (isset($users['data'])) {
                foreach ($users['data'] as $u) {
                    $attr = $u['attributes'];
                    if ($attr['email'] === $user->email) {
                        $user->update([
                            'pterodactyl_id' => $attr['id'],
                            'pterodactyl_uuid' => $attr['uuid'],
                        ]);
                        return $attr;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('Pterodactyl Find User Error', ['message' => $e->getMessage()]);
        }

        return ['error' => true, 'message' => 'Failed to create or find user in Pterodactyl'];
    }

    public function suspendServer($server)
    {
        if (!$this->isConnected()) {
            return ['error' => true, 'message' => 'Pterodactyl is not configured'];
        }

        $result = $this->service->suspendServer($server->pterodactyl_id);
        if (!isset($result['error'])) {
            $server->update([
                'status' => 'suspended',
                'is_suspended' => true,
                'suspended_at' => now(),
                'suspension_reason' => 'Non-payment',
            ]);
            return ['success' => true];
        }
        return $result;
    }

    public function unsuspendServer($server)
    {
        if (!$this->isConnected()) {
            return ['error' => true, 'message' => 'Pterodactyl is not configured'];
        }

        $result = $this->service->unsuspendServer($server->pterodactyl_id);
        if (!isset($result['error'])) {
            $server->update([
                'status' => 'active',
                'is_suspended' => false,
                'suspended_at' => null,
                'suspension_reason' => null,
            ]);
            return ['success' => true];
        }
        return $result;
    }

    public function deleteServer($server)
    {
        if (!$this->isConnected()) {
            return ['error' => true, 'message' => 'Pterodactyl is not configured'];
        }

        $result = $this->service->forceDeleteServer($server->pterodactyl_id);
        if (!isset($result['error'])) {
            $server->delete();
            return ['success' => true];
        }
        return $result;
    }
}