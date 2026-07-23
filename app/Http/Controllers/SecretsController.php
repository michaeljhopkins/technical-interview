<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SecretRequest;
use App\Models\Secret;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\Auth;
use Log;

class SecretsController extends Controller
{
    public function index(): Responsable
    {
        $secrets = Secret::all();
        return Inertia::render('Secrets/Secrets')->with(['secrets' => $secrets]);
    }

    public function create(): Responsable
    {
        return Inertia::render('Secrets/CreateSecret');
    }

    public function show(string $uri): Responsable
    {
        $secret = Secret::whereNull('read_at')->whereUri($uri)->firstOrFail();

        return Inertia::render('Secrets/SecretShow')->with(['secret' => $secret]);
    }

    public function store(SecretRequest $request): RedirectResponse
    {
        Log::info('Post to Secret attempting');
        Log::info('User ID: ' . Auth::id());
        Log::info(json_encode($request->all()));
        $data = $request->validated();

        $secret = Auth::user()->secrets()->create($data);

        Log::info('Secret successfully created');
        Log::info(json_encode($secret));

        return redirect()->route('secrets.index')->with('success', 'Secret created');
    }
}
