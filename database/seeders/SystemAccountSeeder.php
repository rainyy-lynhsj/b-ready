<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SystemAccountSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'adminbready@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('adminbready123!'),
                'role' => 'admin',
                'is_active' => true,
                'permissions' => array_keys(User::allAvailablePermissions()),
                'email_verified_at' => now(),
                'must_change_password' => false,
                'verification_status' => 'approved',
            ]
        );

        User::updateOrCreate(
            ['email' => 'trainerbready@gmail.com'],
            [
                'name' => 'Master Trainer',
                'password' => Hash::make('trainerbready123!'),
                'role' => 'trainer',
                'is_active' => true,
                'permissions' => User::defaultPermissionsForRole('trainer'),
                'email_verified_at' => now(),
                'must_change_password' => false,
                'verification_status' => 'approved',
            ]
        );

        User::updateOrCreate(
            ['email' => 'teacherbready@gmail.com'],
            [
                'name' => 'Teacher Lead',
                'password' => Hash::make('teacherbready123!'),
                'role' => 'teacher',
                'is_active' => true,
                'permissions' => User::defaultPermissionsForRole('teacher'),
                'email_verified_at' => now(),
                'must_change_password' => false,
                'verification_status' => 'approved',
            ]
        );
    }
}
