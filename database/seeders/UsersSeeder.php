<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing data (optional) - using delete instead of truncate
        DB::table('users')->delete();

        // Insert users
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('admin123'), // change as needed
                'role' => 'admin',
                'phone' => '01674423432',
                'address' => 'Mirpur',
                'status' => 'active',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'HR Manager',
                'email' => 'hrmanager@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('hr123'),
                'role' => 'hr_manager',
                'phone' => '01712345678',
                'address' => 'Banani',
                'status' => 'active',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Employee',
                'email' => 'employee@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('em123'),
                'role' => 'employee',
                'phone' => '01898765432',
                'address' => 'Uttara',
                'status' => 'active',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}