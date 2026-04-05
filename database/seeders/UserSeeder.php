<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Owner Hotel',
                'email' => 'owner@louiskienne.com',
                'password' => bcrypt('password'),
                'role' => 'owner',
                'phone' => '081234567001',
            ],
            [
                'name' => 'Manager Operasional',
                'email' => 'manager@louiskienne.com',
                'password' => bcrypt('password'),
                'role' => 'manager',
                'phone' => '081234567002',
            ],
            [
                'name' => 'Supervisor Front Office',
                'email' => 'supervisor@louiskienne.com',
                'password' => bcrypt('password'),
                'role' => 'supervisor',
                'phone' => '081234567003',
            ],
            [
                'name' => 'Staff Reservasi',
                'email' => 'reservasi@louiskienne.com',
                'password' => bcrypt('password'),
                'role' => 'reservasi',
                'phone' => '081234567004',
            ],
            [
                'name' => 'Receptionist',
                'email' => 'receptionist@louiskienne.com',
                'password' => bcrypt('password'),
                'role' => 'receptionist',
                'phone' => '081234567005',
            ],
            [
                'name' => 'Housekeeping',
                'email' => 'housekeeping@louiskienne.com',
                'password' => bcrypt('password'),
                'role' => 'housekeeping',
                'phone' => '081234567006',
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@louiskienne.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'phone' => '081234567007',
            ],
            [
                'name' => 'Finance',
                'email' => 'finance@louiskienne.com',
                'password' => bcrypt('password'),
                'role' => 'finance',
                'phone' => '081234567008',
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
