<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\ParentModel; // Sesuaikan nama model Parent kamu
use Illuminate\Support\Facades\Hash;

class StudentProfileSeeder extends Seeder
{

public function run(): void
{
    // Check if user already exists based on email
    $user = User::updateOrCreate(
        ['email' => 'ahmad@school.id'], // Search criteria
        [
            'username' => 'ahmad123',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]
    );

    $student = Student::updateOrCreate(
        ['email' => 'ahmad@school.id'],
        [
            'user_id' => $user->id,
            'full_name' => 'Ahmad Santoso',
            'gender' => 'm',
            'place_of_birth' => 'Semarang',
            'date_of_birth' => '2007-05-15',
            'phone_number' => '08123456789',
            'home_address' => 'Jl. Merdeka No. 10, Semarang',
            'entry_year' => 2022,
        ]
    );

    // For relations, use sync instead of attach to avoid duplicates
    $parent = ParentModel::firstOrCreate(['full_name' => 'Budi Santoso'], [
        'user_id' => $user->id,
        'phone_number' => '08999888777'
    ]);

    $student->parents()->sync([$parent->id]);
}
}
