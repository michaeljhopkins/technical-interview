<?php

namespace App\Http\Middleware;

use App\Models\Secret;
use Auth;
use Closure;
use Illuminate\Http\Request;
use Log;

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
            Log::info('Secret successfully viewed');
            Log::info('Secret ID: ' . $secret->id);
            return $next($request);
        } else {
            Log::info('Secret cannot be viewed');
            return redirect('/secrets');
        }
    }
}
