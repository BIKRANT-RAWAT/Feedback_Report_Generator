<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = config('services.admin.office_id');
        $adminEmail = config('services.admin.email');
        $adminPassword = config('services.admin.password');

        if (!$adminId || !$adminEmail || !$adminPassword) {
            throw new RuntimeException(
                'Admin credentials are missing from the .env file.'
            );
        }

        $existingUser = User::where('office_id', $adminId)->first();

        if ($existingUser && !$existingUser->isAdmin()) {
            throw new RuntimeException(
                'The configured admin ID already belongs to an employee.'
            );
        }

        $admin = User::firstOrNew([
            'office_id' => $adminId,
        ]);

        $admin->fill([
            'name' => config('services.admin.name'),
            'email' => $adminEmail,
            'password' => $adminPassword,
            'role' => 'admin',
        ]);

        $admin->save();
    }
}
