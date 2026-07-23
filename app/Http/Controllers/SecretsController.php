<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SecretRequest;
use App\Models\Secret;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Illuminate\Contracts\Support\Responsable;

class SecretsController extends Controller
{
    public function index(): Responsable
    {
        return Inertia::render('Secrets');
    }

    public function show(string $uri): Responsable
    {
        $secret = Secret::whereNull('read_at')->whereUri($uri)->firstOrFail();


    }

    public function store(SecretRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $secret = Auth::user()->secrets()->create($data);

        return redirect()->route('secrets.index');
    }
}
