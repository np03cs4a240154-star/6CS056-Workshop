<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@example.com',
        ]);

        $admin->name = 'Administrator';

        // Set the password only when creating the admin account.
        if (!$admin->exists) {
            $admin->password = Hash::make(
                'ChangeThisToYourOwnStrongPassword123!'
            );
        }

        // Assign administrator role.
        $admin->role = 'admin';

        $admin->save();
    }
}
