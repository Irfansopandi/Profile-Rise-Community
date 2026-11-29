<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
        [
            'email' => 'admin1@gmail.com'
        ],
        
        [
            'nama' => 'Super Admin',
            'password' => Hash::make('admin1@gmail.com'),
            'role' => 'admin',
        ]);
        
    }
}
