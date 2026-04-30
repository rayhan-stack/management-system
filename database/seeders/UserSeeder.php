<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            "name" => "admin123",
            "password" => Hash::make("admin123"),
            "email" => "admin123@gmail.com",
            "email_verified_at" => now(),
            "role" => "admin",
        ]);

        User::create([
            "name" => "projek_manager_reguler",
            "password" => Hash::make("projek_manager"),
            "email" => "projek_manager1@gmail.com",
            "email_verified_at" => now(),
            "role" => "pm",
        ]);

        User::create([
            "name" => "member_reguler",
            "password" => Hash::make("member123"),
            "email" => "pengguna123@gmail.com",
            "email_verified_at" => now(),
            "role" => "member"
        ]);

        User::factory()->count(5)->create([
            "role" => "pm",
            "password" => Hash::make("pm123"),
        ]);

        User::factory()->count(20)->create([
            "role" => "member",
            "password" => Hash::make("member123"),
        ]);
    }
}
