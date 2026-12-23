<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireDatabase
{
    public function handle(Request $request, Closure $next)
    {
        if (app()->environment('production') && ! config('database.connections.mysql.url') && ! config('database.connections.mysql.password')) {
            config(['app.waiting_database' => true, 'session.driver' => 'array', 'cache.default' => 'array']);
            if ($request->is('api/*') || ! $request->isMethod('get')) {
                return response()->json(['message' => 'MySQL belum terhubung.'], 503);
            }
        }

        return $next($request);
    }
}
