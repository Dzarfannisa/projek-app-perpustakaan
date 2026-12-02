<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@toko.test']);

        if (! $admin->exists) {
            $admin->name = 'Admin';
            $admin->password = 'password123'; // di-hash otomatis
        }

        $admin->role = 'admin';
        $admin->email_verified_at ??= now();
        $admin->save();
    }
}