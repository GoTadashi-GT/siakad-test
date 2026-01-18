<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixStudentScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Update Room Name di class_details (Sesuai kolom yang ada di image_6f2ec1)
        DB::table('class_details')->where('id', 1)->update([
            'room_name' => 'Room 101',
        ]);

        // 2. Hubungkan Budi Santoso (Student ID 1) ke Kelas (Class Detail ID 1)
        // Ini adalah tabel 'class_students' yang kamu cek di image_6f9b02
        DB::table('class_students')->updateOrInsert(
            ['student_id' => 1],
            ['class_detail_id' => 1]
        );

        $this->command->info('Jembatan data Budi sudah berhasil dipasang!');
    }
}
