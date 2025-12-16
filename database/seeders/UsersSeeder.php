<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Generator $faker)
    {
        User::create(
            [
                'name' => $faker->name,
                'email' => 'admin@demo.com',
                'username' => 'admin@demo.com',
                'password' => Hash::make('demo'),
                'email_verified_at' => now(),
            ]
        );

        User::create(
            [
                'name' => $faker->name,
                'email' => 'manager@demo.com',
                'username' => 'manager@demo.com',
                'password' => Hash::make('demo'),
                'email_verified_at' => now(),
            ]
        );
    }
}
