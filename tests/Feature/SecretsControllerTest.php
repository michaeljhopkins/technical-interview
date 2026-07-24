<?php

namespace Tests\Feature;

use App\Models\Secret;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecretsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_redirected_if_not_logged_in(): void
    {
        $response = $this->get('/secrets');

        $response->assertRedirect('/login');
    }

    public function test_page_works_if_user_is_authed(): void
    {
        $user = User::factory()->create();
        Secret::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/secrets', [
            'X-Inertia' => 'true',
        ]);

        $response->assertStatus(200);
    }

    public function test_unauthed_users_cant_create_secrets(): void
    {
        $response = $this->get('/secrets/create');
        $response->assertRedirect('/login');
    }

    public function test_authed_users_can_create_a_secret(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/secrets/create', [
            'X-Inertia' => 'true',
        ]);

        $response->assertStatus(200);
    }

    public function test_unauthed_users_cant_store(): void
    {
        $response = $this->post('/secrets', [
            'message' => 'Top secret',
        ]);

        $response->assertRedirect('/login');
    }

    public function test_store_method_validates_authed_users_secrets(): void
    {
        $user = User::factory()->create();

        $payload = [
            'message' => 'Top secret message',
            'expires_at' => now()->addDay()->toDateTimeString(),
        ];

        $response = $this->actingAs($user)->post('/secrets', $payload);

        $response->assertRedirect(route('secrets.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('secrets', [
            'user_id' => $user->id,
            'message' => 'Top secret message',
        ]);
    }

    public function test_validation_kicks_out_messages(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/secrets', []);

        $response->assertSessionHasErrors(['message']);
        $this->assertDatabaseCount('secrets', 0);
    }
}
