<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class ProfesseurMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isProfesseur()) {
            return redirect('/');
        }
        return $next($request);
    }
}