<?php

namespace Database\Factories;

use App\Models\Secret;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Secret> */
class SecretFactory extends Factory{
    protected $model = Secret::class;

    public function definition(): array
    {
        return [
            'uri' => $this->faker->word(),//
'message' => $this->faker->word(),
'read_at' => Carbon::now(),
'created_at' => Carbon::now(),
'updated_at' => Carbon::now(),

'user_id' => User::factory(),
        ];
    }
}
