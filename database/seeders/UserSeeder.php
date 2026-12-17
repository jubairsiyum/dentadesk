<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $users = [
            ['name' => 'Admin', 'email' => 'admin@dentadesk.com', 'role' => 'administrator'],
            ['name' => 'Dr. Sher Shah', 'email' => 'doctor@dentadesk.com', 'role' => 'doctor'],
            ['name' => 'Clinic Receptionist', 'email' => 'reception@dentadesk.com', 'role' => 'receptionist'],
            ['name' => 'Dental Assistant', 'email' => 'staff@dentadesk.com', 'role' => 'dental-assistant'],
            ['name' => 'Demo Patient', 'email' => 'patient@dentadesk.com', 'role' => null],
        ];

        foreach ($users as $user) {
            $model = User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            $model->update([
                'role_id' => $user['role'] ? Role::where('slug', $user['role'])->value('id') : null,
            ]);
        }
    }
}
