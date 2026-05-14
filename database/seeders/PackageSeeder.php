<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run()
    {
        $packages = [
            ['name' => '3 Hours Plan',  'duration' => '3 Hours', 'price' => 2.00,  'description' => 'Perfect for a quick session.'],
            ['name' => '5 Hours Plan',  'duration' => '5 Hours', 'price' => 3.00,  'description' => 'A few hours of browsing.'],
            ['name' => '1 Day Plan',    'duration' => '1 Day',   'price' => 5.00,  'description' => 'Full day unlimited access.'],
            ['name' => '3 Days Plan',   'duration' => '3 Days',  'price' => 10.00, 'description' => 'Great for a short stay.'],
            ['name' => '1 Week Plan',   'duration' => '1 Week',  'price' => 20.00, 'description' => 'Stay connected all week.'],
            ['name' => '1 Month Plan',  'duration' => '1 Month', 'price' => 50.00, 'description' => 'Best value for regular users.'],
        ];

        foreach ($packages as $data) {
            Package::firstOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['is_active' => true])
            );
        }
    }
}
