<?php

namespace Tests\Feature;

use App\Models\Secret;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecretViewingMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthed_users_can_view_a_secret_and_its_deleted_after(): void
    {
        $secret = Secret::factory()->create([
            'read_at' => null,
            'expires_at' => now()->addHour(),
        ]);

        $response = $this->get('/secrets/'.$secret->uri, ['X-Inertia' => 'true',]);

        $response->assertOk();
        $this->assertDatabaseMissing('secrets', ['id' => $secret->id]);
    }

    public function test_authed_users_cant_view_secrets_and_secrets_arent_deleted(): void
    {
        $user = User::factory()->create();

        $secret = Secret::factory()->create([
            'read_at' => null,
            'expires_at' => now()->addHour(),
        ]);

        $response = $this->actingAs($user)->get('/secrets/'.$secret->uri);

        $response->assertRedirect('/secrets');
        $this->assertDatabaseHas('secrets', ['id' => $secret->id]);
    }

    public function test_secrets_can_only_be_viewed_once(): void
    {
        $secret = Secret::factory()->create([
            'read_at' => now()->subMinute(),
            'expires_at' => now()->addHour(),
        ]);

        $response = $this->get('/secrets/'.$secret->uri);

        $response->assertRedirect('/secrets');
        $this->assertDatabaseHas('secrets', ['id' => $secret->id]);
    }

    public function test_expired_secrets_can_not_be_viewed(): void
    {
        $secret = Secret::factory()->create([
            'read_at' => null,
            'expires_at' => now()->subMinute(),
        ]);

        $response = $this->get('/secrets/'.$secret->uri);

        $response->assertRedirect('/secrets');
        $this->assertDatabaseHas('secrets', ['id' => $secret->id]);
    }
}
