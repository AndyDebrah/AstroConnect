<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseFactory extends Factory
{
    public function definition()
    {
        return [
            'user_id'        => User::factory(),
            'package_id'     => Package::factory(),
            'amount'         => fake()->randomElement([2.00, 3.00, 5.00, 10.00, 20.00, 50.00]),
            'status'         => fake()->randomElement(['pending', 'completed', 'failed']),
            'payment_method' => 'mobile_money',
            'transaction_id' => null,
            'expires_at'     => null,
        ];
    }
}
