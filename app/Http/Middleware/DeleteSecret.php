<?php

namespace App\Http\Middleware;

use App\Models\Secret;
use Closure;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Str;

class DeleteSecret extends Middleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $secret = Secret::whereUri(Str::after($request->uri(), '/secrets/'))->first();

        $secret->delete();

        return $response;
    }
}
