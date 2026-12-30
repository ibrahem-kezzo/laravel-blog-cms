<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultPassword = config('app.seeder_default_password') ?: Str::random(40);
        $password = Hash::make($defaultPassword);

        // 10 regular users
       // 5 Editors (assign role; assumes Spatie or similar; adjust if custom)
        User::factory(5)->create(['password' => $password])->each(function ($user) {
            $user->assignRole('editor'); // If using Spatie Permissions
        });

        // 10 regular users
        User::factory(10)->create(['password' => $password]);
    }
}
