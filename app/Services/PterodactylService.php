<?php
namespace App\Services;

use App\Models\PterodactylSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PterodactylService
{
    protected $settings;
    protected $baseUrl;
    protected $apiKey;
    protected $clientKey;
    protected $timeout;
    protected $connectTimeout;
    protected $sslVerify;

    public function __construct()
    {
        $this->settings = PterodactylSetting::getActive();
        if ($this->settings) {
            $this->baseUrl = rtrim($this->settings->panel_url, '/');
            $this->apiKey = $this->settings->api_key;
            $this->clientKey = $this->settings->client_api_key;
            $this->timeout = $this->settings->timeout ?? 30;
            $this->connectTimeout = $this->settings->connect_timeout ?? 10;
            $this->sslVerify = $this->settings->ssl_verify ?? true;
        }
    }

    public function isConfigured()
    {
        return $this->settings && $this->baseUrl && $this->apiKey;
    }

    protected function request($method, $endpoint, $data = [], $useClientKey = false)
    {
        if (!$this->isConfigured()) {
            throw new \Exception('Pterodactyl is not configured');
        }

        $key = $useClientKey && $this->clientKey ? $this->clientKey : $this->apiKey;
        $url = $this->baseUrl . '/api/application' . $endpoint;

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $key,
                'Content-Type' => 'application/json',
                'Accept' => 'Application/vnd.pterodactyl.v1+json',
            ])
            ->timeout($this->timeout)
            ->connectTimeout($this->connectTimeout)
            ->withOptions(['verify' => $this->sslVerify])
            ->$method($url, $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Pterodactyl API Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'url' => $url,
            ]);

            return ['error' => true, 'status' => $response->status(), 'message' => $response->body()];
        } catch (\Exception $e) {
            Log::error('Pterodactyl API Exception', ['message' => $e->getMessage()]);
            return ['error' => true, 'message' => $e->getMessage()];
        }
    }

    // ============ USERS ============
    public function getUsers($page = 1)
    {
        return $this->request('get', '/users?page=' . $page);
    }

    public function getUser($id)
    {
        return $this->request('get', '/users/' . $id);
    }

    public function getUserByExternalId($externalId)
    {
        return $this->request('get', '/users/external/' . $externalId);
    }

    public function createUser($data)
    {
        return $this->request('post', '/users', [
            'email' => $data['email'],
            'username' => $data['username'],
            'first_name' => $data['first_name'] ?? $data['name'],
            'last_name' => $data['last_name'] ?? 'User',
            'password' => $data['password'],
            'root_admin' => false,
            'language' => 'en',
        ]);
    }

    public function updateUser($id, $data)
    {
        return $this->request('patch', '/users/' . $id, $data);
    }

    public function deleteUser($id)
    {
        return $this->request('delete', '/users/' . $id);
    }

    // ============ SERVERS ============
    public function getServers($page = 1)
    {
        return $this->request('get', '/servers?page=' . $page . '&include=allocations,egg,nest,node,user');
    }

    public function getServer($id)
    {
        return $this->request('get', '/servers/' . $id . '?include=allocations,egg,nest,node,user');
    }

    public function getServerByExternalId($externalId)
    {
        return $this->request('get', '/servers/external/' . $externalId);
    }

    public function createServer($data)
    {
        $payload = [
            'name' => $data['name'],
            'user' => (int) $data['user_id'],
            'egg' => (int) $data['egg_id'],
            'docker_image' => $data['docker_image'] ?? 'ghcr.io/pterodactyl/yolks:java_17',
            'startup' => $data['startup'] ?? 'java -Xms128M -XX:MaxRAMPercentage=95.0 -jar {{SERVER_JARFILE}}',
            'environment' => $data['environment'] ?? [],
            'limits' => [
                'memory' => (int) $data['memory'],
                'swap' => (int) ($data['swap'] ?? 0),
                'disk' => (int) $data['disk'],
                'io' => (int) ($data['io'] ?? 500),
                'cpu' => (int) ($data['cpu'] ?? 100),
            ],
            'feature_limits' => [
                'databases' => (int) ($data['databases'] ?? 0),
                'allocations' => (int) ($data['allocations'] ?? 0),
                'backups' => (int) ($data['backups'] ?? 0),
            ],
            'allocation' => [
                'default' => (int) $data['allocation_id'],
            ],
        ];

        if (!empty($data['description'])) {
            $payload['description'] = $data['description'];
        }

        return $this->request('post', '/servers', $payload);
    }

    public function updateServerDetails($id, $data)
    {
        return $this->request('patch', '/servers/' . $id . '/details', $data);
    }

    public function updateServerBuild($id, $data)
    {
        $payload = [
            'allocation' => (int) $data['allocation_id'],
            'memory' => (int) $data['memory'],
            'swap' => (int) ($data['swap'] ?? 0),
            'disk' => (int) $data['disk'],
            'io' => (int) ($data['io'] ?? 500),
            'cpu' => (int) ($data['cpu'] ?? 100),
            'threads' => null,
            'feature_limits' => [
                'databases' => (int) ($data['databases'] ?? 0),
                'allocations' => (int) ($data['allocations'] ?? 1),
                'backups' => (int) ($data['backups'] ?? 0),
            ],
        ];
        return $this->request('patch', '/servers/' . $id . '/build', $payload);
    }

    public function updateServerStartup($id, $data)
    {
        return $this->request('patch', '/servers/' . $id . '/startup', $data);
    }

    public function suspendServer($id)
    {
        return $this->request('post', '/servers/' . $id . '/suspend');
    }

    public function unsuspendServer($id)
    {
        return $this->request('post', '/servers/' . $id . '/unsuspend');
    }

    public function reinstallServer($id)
    {
        return $this->request('post', '/servers/' . $id . '/reinstall');
    }

    public function deleteServer($id)
    {
        return $this->request('delete', '/servers/' . $id);
    }

    public function forceDeleteServer($id)
    {
        return $this->request('delete', '/servers/' . $id . '/force');
    }

    // ============ NODES ============
    public function getNodes($page = 1)
    {
        return $this->request('get', '/nodes?page=' . $page);
    }

    public function getNode($id)
    {
        return $this->request('get', '/nodes/' . $id . '?include=allocations,location');
    }

    public function getNodeAllocations($nodeId, $page = 1)
    {
        return $this->request('get', '/nodes/' . $nodeId . '/allocations?page=' . $page);
    }

    // ============ NESTS & EGGS ============
    public function getNests($page = 1)
    {
        return $this->request('get', '/nests?page=' . $page);
    }

    public function getNest($id)
    {
        return $this->request('get', '/nests/' . $id);
    }

    public function getEggs($nestId, $page = 1)
    {
        return $this->request('get', '/nests/' . $nestId . '/eggs?include=variables&page=' . $page);
    }

    public function getEgg($nestId, $eggId)
    {
        return $this->request('get', '/nests/' . $nestId . '/eggs/' . $eggId . '?include=variables');
    }

    // ============ LOCATIONS ============
    public function getLocations($page = 1)
    {
        return $this->request('get', '/locations?page=' . $page);
    }

    // ============ SYNC METHODS ============
    public function syncAll()
    {
        $results = [
            'users' => $this->syncUsers(),
            'nodes' => $this->syncNodes(),
            'locations' => $this->syncLocations(),
            'nests' => $this->syncNests(),
            'servers' => $this->syncServers(),
        ];
        return $results;
    }

    public function syncUsers()
    {
        $users = [];
        $page = 1;
        do {
            $response = $this->getUsers($page);
            if (isset($response['data'])) {
                foreach ($response['data'] as $user) {
                    $users[] = $user['attributes'];
                }
            }
            $page++;
        } while (isset($response['meta']['pagination']['current_page']) && 
                 $response['meta']['pagination']['current_page'] < $response['meta']['pagination']['total_pages']);

        Cache::put('pterodactyl_users', $users, 3600);
        return count($users);
    }

    public function syncNodes()
    {
        $nodes = [];
        $page = 1;
        do {
            $response = $this->getNodes($page);
            if (isset($response['data'])) {
                foreach ($response['data'] as $node) {
                    $attr = $node['attributes'];
                    \App\Models\Node::updateOrCreate(
                        ['pterodactyl_id' => $attr['id']],
                        [
                            'uuid' => $attr['uuid'],
                            'name' => $attr['name'],
                            'fqdn' => $attr['fqdn'],
                            'scheme' => $attr['scheme'],
                            'behind_proxy' => $attr['behind_proxy'],
                            'public' => $attr['public'],
                            'location_id' => $attr['location_id'],
                            'memory' => $attr['memory'],
                            'memory_overallocate' => $attr['memory_overallocate'],
                            'disk' => $attr['disk'],
                            'disk_overallocate' => $attr['disk_overallocate'],
                            'upload_size' => $attr['upload_size'],
                            'daemon_listen' => $attr['daemon_listen'],
                            'daemon_sftp' => $attr['daemon_sftp'],
                            'daemon_base' => $attr['daemon_base'],
                        ]
                    );
                    $nodes[] = $attr;
                }
            }
            $page++;
        } while (isset($response['meta']['pagination']['current_page']) && 
                 $response['meta']['pagination']['current_page'] < $response['meta']['pagination']['total_pages']);

        return count($nodes);
    }

    public function syncLocations()
    {
        $locations = [];
        $page = 1;
        do {
            $response = $this->getLocations($page);
            if (isset($response['data'])) {
                foreach ($response['data'] as $loc) {
                    $attr = $loc['attributes'];
                    \App\Models\Location::updateOrCreate(
                        ['pterodactyl_id' => $attr['id']],
                        ['short' => $attr['short'], 'long' => $attr['long']]
                    );
                    $locations[] = $attr;
                }
            }
            $page++;
        } while (isset($response['meta']['pagination']['current_page']) && 
                 $response['meta']['pagination']['current_page'] < $response['meta']['pagination']['total_pages']);

        return count($locations);
    }

    public function syncNests()
    {
        $nests = [];
        $page = 1;
        do {
            $response = $this->getNests($page);
            if (isset($response['data'])) {
                foreach ($response['data'] as $nest) {
                    $attr = $nest['attributes'];
                    \App\Models\Nest::updateOrCreate(
                        ['pterodactyl_id' => $attr['id']],
                        ['uuid' => $attr['uuid'], 'name' => $attr['name'], 'description' => $attr['description'] ?? '']
                    );

                    // Sync eggs
                    $eggResponse = $this->getEggs($attr['id']);
                    if (isset($eggResponse['data'])) {
                        foreach ($eggResponse['data'] as $egg) {
                            $eAttr = $egg['attributes'];
                            \App\Models\Egg::updateOrCreate(
                                ['pterodactyl_id' => $eAttr['id']],
                                [
                                    'uuid' => $eAttr['uuid'],
                                    'name' => $eAttr['name'],
                                    'description' => $eAttr['description'] ?? '',
                                    'nest_id' => $attr['id'],
                                    'nest_name' => $attr['name'],
                                    'author' => $eAttr['author'] ?? '',
                                    'docker_images' => json_encode($eAttr['docker_images'] ?? []),
                                    'config_files' => json_encode($eAttr['config']['files'] ?? []),
                                    'config_startup' => json_encode($eAttr['config']['startup'] ?? []),
                                    'config_logs' => json_encode($eAttr['config']['logs'] ?? []),
                                    'config_stop' => json_encode($eAttr['config']['stop'] ?? []),
                                    'variables' => json_encode($eAttr['relationships']['variables']['data'] ?? []),
                                    'startup_cmd' => $eAttr['startup'] ?? '',
                                ]
                            );
                        }
                    }
                    $nests[] = $attr;
                }
            }
            $page++;
        } while (isset($response['meta']['pagination']['current_page']) && 
                 $response['meta']['pagination']['current_page'] < $response['meta']['pagination']['total_pages']);

        return count($nests);
    }

    public function syncServers()
    {
        $servers = [];
        $page = 1;
        do {
            $response = $this->getServers($page);
            if (isset($response['data'])) {
                foreach ($response['data'] as $server) {
                    $servers[] = $server['attributes'];
                }
            }
            $page++;
        } while (isset($response['meta']['pagination']['current_page']) && 
                 $response['meta']['pagination']['current_page'] < $response['meta']['pagination']['total_pages']);

        Cache::put('pterodactyl_servers', $servers, 3600);
        return count($servers);
    }
}
