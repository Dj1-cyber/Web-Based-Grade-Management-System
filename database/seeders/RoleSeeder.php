<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rvu.edu'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'registrar@rvu.edu'],
            [
                'name' => 'Registrar',
                'password' => Hash::make('password'),
                'role' => 'registrar',
            ]
        );

        User::updateOrCreate(
            ['email' => 'teacher@rvu.edu'],
            [
                'name' => 'Teacher',
                'password' => Hash::make('password'),
                'role' => 'teacher',
            ]
        );

        User::updateOrCreate(
            ['email' => 'student@rvu.edu'],
            [
                'name' => 'Student',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]
        );
    }
}