<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user if not exists
        if (!User::where('email', 'admin@simamang.id')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@simamang.id',
                'password' => Hash::make('admin123'), // You should change this in production
                'role' => 'admin',
                'is_verified' => true,
                'email_verified_at' => now(),
            ]);
            
            $this->command->info('Admin user created successfully!');
            $this->command->info('Email: admin@simamang.id');
            $this->command->info('Password: admin123');
        } else {
            $this->command->info('Admin user already exists.');
        }

        // Create regular user Muhammad Fahri if not exists
        if (!User::where('email', 'fahri@example.com')->exists()) {
            User::create([
                'name' => 'Muhammad Fahri', 
                'email' => 'fahri@example.com',
                'password' => Hash::make('password123'), // User should change this on first login
                'role' => 'user',
                'is_verified' => true,
                'email_verified_at' => now(),
            ]);
            
            $this->command->info('\nRegular user created successfully!');
            $this->command->info('Name: Muhammad Fahri');
            $this->command->info('Email: fahri@example.com');
            $this->command->info('Password: password123');
        } else {
            $this->command->info('\nUser Muhammad Fahri already exists.');
        }
    }
}
