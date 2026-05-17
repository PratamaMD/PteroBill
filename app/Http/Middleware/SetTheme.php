<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        $theme = auth()->check() ? auth()->user()->theme : 'default';
        view()->share('currentTheme', $theme);
        return $next($request);
    }
}
