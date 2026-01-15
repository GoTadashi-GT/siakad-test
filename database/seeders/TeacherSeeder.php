<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TeacherModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            [
                'username' => 'teacher1',
                'email' => 'teacher1@example.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
            ]
        );

        TeacherModel::updateOrCreate(
            [
                'user_id' => $user->id,
                'full_name' => 'Siti Aminah',
                'email' => 'teacher1@example.com',
                'gender' => 'f',
                'place_of_birth' => 'Bandung',
                'date_of_birth' => '1985-02-20',
                'phone_number' => '081377788899',
                'home_address' => 'Jl. Pendidikan No.5',
            ],
        );

        $user = User::updateOrCreate(
            [
                'username' => 'teacher2',
                'email' => 'teacher2@example.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
            ]
        );

        TeacherModel::updateOrCreate(
            [
                'user_id' => $user->id,
                'full_name' => 'Putri Lestari',
                'email' => 'teacher2@example.com',
                'gender' => 'f',
                'place_of_birth' => 'Bandung',
                'date_of_birth' => '1990-07-15',
                'phone_number' => '081366677755',
                'home_address' => 'Jl. Guru No.10',
            ]
        );
    }
}
