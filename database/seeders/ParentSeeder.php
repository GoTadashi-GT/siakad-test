<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ParentModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'username' => 'parent1',
            'email' => 'parent1@example.com',
            'password' => Hash::make('password'),
            'role' => 'parent',
        ]);

        ParentModel::create([
            'user_id' => $user->id,
            'full_name' => 'Ahmad Santoso',
            'email' => 'parent1@example.com',
            'gender' => 'm',
            'phone_number' => '081298765432',
            'home_address' => 'Jl. Merdeka No.1',
        ]);
    }
}
