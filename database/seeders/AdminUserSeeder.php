<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder for creating admin user
 * 
 * Creates a dummy admin user who will receive email notifications
 * about low stock levels and daily sales reports.
 */
class AdminUserSeeder extends Seeder
{
    /**
     * Run the seeder.
     */
    public function run(): void
    {
        // Check if admin already exists
        $admin = User::where('email', 'admin@example.com')->first();

        if (!$admin) {
            // Create admin user
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'), // Default password for testing
            ]);

            $this->command->info('Admin user successfully created.');
            $this->command->info('Email: admin@example.com');
            $this->command->info('Password: password');
        } else {
            $this->command->info('Admin user already exists.');
        }
    }
}
