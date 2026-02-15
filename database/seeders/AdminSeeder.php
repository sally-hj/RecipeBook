<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            // First Admin User
            [
                'firstname' => 'Admin',
                'lastname' => 'Chef',
                'email' => 'chef@gmail.com',
                'role' => 'chef',
                'password' => Hash::make('Salma'), // Replace 'Salma' with a secure password
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Second User
            [
                'firstname' => 'salma',
                'lastname' => 'haji',
                'email' => 'salma@gmail.com',
                'role' => 'user', // Or another role if needed
                'password' => Hash::make('salma2003'), // Replace with a secure password
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Third User
            [
                'firstname' => 'asma',
                'lastname' => 'ou',
                'email' => 'asma@gmail.com',
                'role' => 'user', // Example of different role (could be 'admin' or other)
                'password' => Hash::make('asma2003'), // Replace with a secure password
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
