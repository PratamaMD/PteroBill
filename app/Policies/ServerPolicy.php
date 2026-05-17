<?php
namespace App\Policies;
use App\Models\Server;
use App\Models\User;
class ServerPolicy
{
    public function view(User $user, Server $server): bool
    {
        return $user->isAdmin() || $server->user_id === $user->id;
    }
}
