<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRoleAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->role?->name !== 'admin') {
            return response()->json(['meta' => 'Accés només per a administradors'], 403);
        }

        return $next($request);
    }
}
