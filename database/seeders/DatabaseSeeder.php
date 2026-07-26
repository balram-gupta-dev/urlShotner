<?php

namespace Database\Seeders;

use App\Models\User;
use App\Constants\CommonConstants;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'superadmin@example.com',
            'password' => "superadmin@123",
            'role' => CommonConstants::ROLE_SUPER_ADMIN,
        ]);
    }
}
