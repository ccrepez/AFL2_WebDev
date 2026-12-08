<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->is_admin == false) {
            abort(403, 'Halaman ini khusus admin.');
        }

        return $next($request);
    }
}
