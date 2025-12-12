<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin user already exists
        $adminExists = User::where('email', 'admin@wmelevators.com')->exists();
        
        if (!$adminExists) {
            User::create([
                'name' => 'Omar Hamolaila',
                'email' => 'admin@wmelevators.com',
                'password' => Hash::make('admin@123'), // Strong password
                'utype' => 'ADM',
                'email_verified_at' => now(),
                'status' => 'active',
                'account_expires_at' => null, // Admin accounts don't expire
            ]);
            
            $this->command->info('Admin user created successfully!');
            $this->command->info('Email: admin@wmelevators.com');
            $this->command->info('Password: admin@123');
        } else {
            $this->command->info('Admin user already exists.');
        }
    }
}

