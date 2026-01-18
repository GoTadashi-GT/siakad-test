<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixStudentScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan ada data di tabel class_details
        DB::table('class_details')->updateOrInsert(
            ['id' => 1],
            ['room_name' => 'Room 101', 'class_name' => 'VII-A']
        );

        // 2. Hubungkan Budi (ID 1) ke Kelas ID 1 di tabel pivot
        // Inilah "jembatan" yang dicari oleh Controller kamu
        DB::table('class_students')->updateOrInsert(
            ['student_id' => 1],
            ['class_detail_id' => 1]
        );

        // 3. Pastikan Jadwal ada untuk Kelas ID 1
        DB::table('class_schedules')->updateOrInsert(
            [
                'class_detail_id' => 1,
                'day' => 'monday',
                'start_time' => '07:30:00',
            ],
            [
                'subject_id' => 1, // Pastikan ada subject ID 1
                'teacher_id' => 1, // Pastikan ada teacher ID 1
                'end_time' => '08:30:00',
            ]
        );

        $this->command->info('Data Budi dan Jadwal sudah dipaksa terhubung!');
    }
}
