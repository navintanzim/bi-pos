<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class PlatformAdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('PLATFORM_ADMIN_NAME');
        $email = env('PLATFORM_ADMIN_EMAIL');
        $password = env('PLATFORM_ADMIN_PASSWORD');

        if (! $name || ! $email || ! $password) {
            throw new RuntimeException(
                'Platform admin credentials are missing from the .env file.'
            );
        }

        $admin = User::firstOrNew([
            'email' => $email,
        ]);

        if (! $admin->exists) {
            $admin->name = $name;
            $admin->password = Hash::make($password);
        }

        $admin->forceFill([
            'is_platform_admin' => true,
            'email_verified_at' => now(),
        ]);

        $admin->save();
    }
}