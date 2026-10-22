<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Kredensial diambil dari env agar tidak ada password default di repo.
     * Set SUPERUSER_EMAIL dan SUPERUSER_PASSWORD sebelum menjalankan seeder ini.
     */
    public function run(): void
    {
        $email = env('SUPERUSER_EMAIL');
        $password = env('SUPERUSER_PASSWORD');

        if (! $email || ! $password) {
            $password = Str::password(16);

            $this->command?->warn('SUPERUSER_EMAIL / SUPERUSER_PASSWORD tidak diset.');
            $this->command?->warn('Menggunakan email acak dan password sementara di bawah ini:');
            $this->command?->line('  email: '.($email ?? 'superadmin@example.com'));
            $this->command?->line('  password: '.$password);
        }

        $user = User::firstOrCreate(
            ['email' => $email ?? 'superadmin@example.com'],
            [
                'name' => env('SUPERUSER_NAME', 'Superadmin'),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ],
        );

        $user->syncPermissions(['admin-user']);
    }
}
