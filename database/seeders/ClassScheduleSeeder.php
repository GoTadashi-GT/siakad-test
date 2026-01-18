<?php

namespace Database\Seeders;

use App\Models\ClassScheduleModel;
use App\Models\ClassDetailModel;
use App\Models\SubjectModel;
use App\Models\TeacherModel;
use Illuminate\Database\Seeder;

class ClassScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID dari masing-masing tabel (pastikan tabel ini sudah ada isinya)
        $classId = ClassDetailModel::first()->id ?? 1;
        $mathId = SubjectModel::where('name', 'like', '%Matematika%')->first()->id ?? 1;
        $ipaId = SubjectModel::where('name', 'like', '%Ilmu Pengetahuan Alam%')->first()->id ?? 2;
        $teacherId = TeacherModel::first()->id ?? 1;

        // Data 1: Matematika
        ClassScheduleModel::updateOrCreate(
            [
                'class_detail_id' => $classId,
                'subject_id' => $mathId,
                'day' => 'monday',
                'start_time' => '07:30:00', // Gunakan format H:i:s
            ],
            [
                'teacher_id' => $teacherId,
                'end_time' => '09:00:00',
            ]
        );

        // Data 2: IPA
        ClassScheduleModel::updateOrCreate(
            [
                'class_detail_id' => $classId,
                'subject_id' => $ipaId,
                'day' => 'monday',
                'start_time' => '09:00:00',
            ],
            [
                'teacher_id' => $teacherId,
                'end_time' => '11:00:00',
            ]
        );
    }
}
