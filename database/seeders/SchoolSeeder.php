<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\TeacherModel;
use App\Models\SubjectModel;
use App\Models\ClassScheduleModel;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User untuk Teacher (Sesuai kolom: username, email, password, role)
        $userTeacher = User::query()->create([
            'username' => 'teacher_test',
            'email'    => 'teacher_test@example.com',
            'password' => bcrypt('password123'),
            'role'     => 'teacher',
        ]);

        // 2. Buat Teacher (Sesuai kolom NOT NULL di screenshot: user_id, full_name, gender, place_of_birth, dll)
        $teacher = TeacherModel::query()->create([
            'user_id'        => $userTeacher->id,
            'full_name'      => 'Mrs. Siti Aminah',
            'email'          => 'teacher_test@example.com',
            'gender'         => 'f', // Sesuai data di screenshot 'f'
            'place_of_birth' => 'Semarang',
            'date_of_birth'  => '1985-02-20',
            'phone_number'   => '08123456789',
            'home_address'   => 'Jl. Pendidikan No. 10',
        ]);

        // 3. Buat Subject
        $subject = SubjectModel::query()->create([
            'name'          => 'Mathematics',
            'subject_group' => 'A',
            'weekly_hours'  => 4,
            'curriculum'    => 'Merdeka',
        ]);

        // 4. Buat Jadwal
        // PASTIKAN ID class_detail_id 1 sudah ada di tabel class_details!
        ClassScheduleModel::query()->create([
            'class_detail_id' => 1,
            'subject_id'      => $subject->id,
            'teacher_id'      => $teacher->id,
            'day'             => 'monday',
            'start_time'      => '07:30:00',
            'end_time'        => '08:30:00',
        ]);
    }
}
