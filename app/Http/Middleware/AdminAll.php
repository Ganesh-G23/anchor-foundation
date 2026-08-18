<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAll
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session(config('admin.session_token_key'))) {
            return redirect('admin/login');
        }

        return $next($request);
    }
}
