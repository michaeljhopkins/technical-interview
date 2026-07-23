<?php

namespace App\Http\Middleware;

use App\Models\Secret;
use Auth;
use Closure;
use Illuminate\Http\Request;

class SecretCanBeViewedMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $secret = Secret::whereUri($request->uri)->firstOrFail();

        if (
            is_null($secret->read_at) &&
            (is_null($secret->expires_at) || $secret->expires_at->isFuture()) &&
            ! Auth::user()
        ) {
            return $next($request);
        } else {
            return redirect('/secrets');
        }
    }
}
