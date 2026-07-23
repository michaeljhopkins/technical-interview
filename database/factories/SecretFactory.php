<?php

namespace Database\Factories;

use App\Models\Secret;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Str;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Secret> */
class SecretFactory extends Factory
{
    protected $model = Secret::class;

    public function definition(): array
    {
        return [
            'uri' => Str::random(40),
            'message' => $this->faker->word(),

            'user_id' => User::factory(),
        ];
    }
}
