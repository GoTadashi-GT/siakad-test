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
        $user = User::updateOrCreate(
            [
                'username' => 'student1',
                'email' => 'student1@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]
        );

        StudentModel::updateOrCreate(
            [
                'user_id' => $user->id,
                'full_name' => 'Budi Santoso',
                'email' => 'student1@example.com',
                'gender' => 'm',
                'place_of_birth' => 'Jakarta',
                'date_of_birth' => '2008-05-12',
                'phone_number' => '081234567890',
                'home_address' => 'Jl. Merdeka No.1',
                'entry_year' => 2023,
            ]
        );

        $user = User::updateOrCreate(
            [
                'username' => 'student2',
                'email' => 'student2@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]
        );

        StudentModel::updateOrCreate(
            [
                'user_id' => $user->id,
                'full_name' => 'Alexa Johnson',
                'email' => 'student2@example.com',
                'gender' => 'f',
                'place_of_birth' => 'Bandung',
                'date_of_birth' => '2007-11-23',
                'phone_number' => '082345678901',
                'home_address' => 'Jl. Sudirman No.2',
                'entry_year' => 2024,
            ]
        );
    }
}
