<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition()
    {
        // Generate a valid Ghana-format phone number
        $prefixes = ['024', '054', '055', '020', '050', '027', '057', '026'];
        $prefix   = fake()->randomElement($prefixes);
        $phone    = $prefix . fake()->numerify('#######');

        return [
            'name'           => fake()->name(),
            'phone'          => $phone,
            'password'       => '$2y$04$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'is_admin'       => false,
            'remember_token' => Str::random(10),
        ];
    }
}
