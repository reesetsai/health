<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    // 建立系統管理員
        \App\Models\User::create([
            'name' => 'System Admin',
            'email' => 'admin@health.com',
            'password' => bcrypt('12976504'),
            'role' => 'admin',
        ]);

        // 建立業務管理者
        \App\Models\User::create([
            'name' => 'Diet Manager',
            'email' => 'manager@health.com',
            'password' => bcrypt('12976504'),
            'role' => 'manager',
        ]);
    }
}
