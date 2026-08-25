<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], ['name' => 'admin', 'password' => '1234']);
        User::updateOrCreate(['email' => 'user@example.com'], ['name' => 'user', 'password' => '1234']);
    }
}
