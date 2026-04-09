<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SuperUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'name' => 'Gilang Superadmin',
            'email' => 'gilang@admin.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'blocked_at' => null,
        ];

        $permission = [
            'admin-user',
            'admin-keuangan',
        ];

        $newUser = User::create($data);
        $newUser->syncPermissions($permission);
    }
}
