<?php

namespace Database\Seeders;

use App\Models\M_User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        M_User::firstOrCreate(
            ['username' => 'admin'],
            ['nama' => 'Administrator', 'password' => bcrypt('admin123'), 'role' => 'admin']
        );

        M_User::firstOrCreate(
            ['username' => 'user1'],
            ['nama' => 'Staff Gudang', 'password' => bcrypt('user123'), 'role' => 'user']
        );
    }
}

