<?php

namespace App\Http\Middleware;

use App\Models\Secret;
use Closure;
use Illuminate\Http\Request;
use Inertia\Middleware;

class DeleteSecretMiddleware extends Middleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        Secret::whereUri($request->uri())->delete();

        return $response;
    }
}
