<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@eventbook.com'],
            [
                'name'     => 'Super Admin',
                'email'    => 'admin@eventbook.com',
                'password' => Hash::make('Admin@123'),
                'role'     => 'admin',
            ]
        );

        $this->command->info('Admin created: admin@eventbook.com / Admin@123');
    }
}
