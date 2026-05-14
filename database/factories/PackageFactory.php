<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PackageFactory extends Factory
{
    public function definition()
    {
        $durations = ['1 Hour', '3 Hours', '5 Hours', '1 Day', '3 Days', '1 Week', '1 Month'];
        $duration  = fake()->randomElement($durations);

        return [
            'name'        => $duration . ' Plan',
            'duration'    => $duration,
            'price'       => fake()->randomElement([2.00, 3.00, 5.00, 10.00, 20.00, 50.00]),
            'description' => fake()->optional()->sentence(),
            'is_active'   => true,
        ];
    }
}
