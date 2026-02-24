<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Test tenant',
            'email' => 'test@tenant1.com',
            'password' => Hash::make('password123'),
            'tenant_id' => 1,
        ]);
        User::create([
            'name' => 'Test tenant 2',
            'email' => 'test@tenant2.com',
            'password' => Hash::make('password123'),
            'tenant_id' => 2,
        ]);
    }
}
