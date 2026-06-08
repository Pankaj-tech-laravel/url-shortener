<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShortUrlFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => Str::random(7),
            'long_url' => $this->faker->url(),
            'user_id' => User::factory(),
            'company_id' => Company::factory(),
            'visits' => 0,
        ];
    }
}
