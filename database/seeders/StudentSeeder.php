<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudentModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'username' => 'student1',
            'email' => 'student1@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        StudentModel::create([
            'user_id' => $user->id,
            'full_name' => 'Budi Santoso',
            'email' => 'student1@example.com',
            'gender' => 'm',
            'place_of_birth' => 'Jakarta',
            'date_of_birth' => '2008-05-12',
            'phone_number' => '081234567890',
            'home_address' => 'Jl. Merdeka No.1',
            'entry_year' => 2023,
        ]);
    }
}
