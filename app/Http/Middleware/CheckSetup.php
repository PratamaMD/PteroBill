<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\File;

class CheckSetup
{
    public function handle(Request $request, Closure $next): Response
    {
        $setupFile = base_path('.setup_completed');
        if (!File::exists($setupFile) && !$request->is('setup*') && !$request->is('assets*')) {
            return redirect()->route('setup.index');
        }
        if (File::exists($setupFile) && $request->is('setup*')) {
            return redirect('/');
        }
        return $next($request);
    }
}
