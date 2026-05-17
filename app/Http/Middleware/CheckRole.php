<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = auth()->user();
        if (!$user) return redirect()->route('login');

        $allowedRoles = array_map('intval', $roles);
        if (!in_array($user->role_id, $allowedRoles) && !$user->isAdmin()) {
            abort(403, __('messages.unauthorized'));
        }

        return $next($request);
    }
}
