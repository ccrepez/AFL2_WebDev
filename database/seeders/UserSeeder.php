<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Divija',
            'email' => 'admin@divija.com',
            'password' => Hash::make('admin123'),
        ]);

        $admin->is_admin = true;
        $admin->save();
    }
}
