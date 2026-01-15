<?php

namespace Database\Seeders;

use App\Models\AttendanceModel;
use App\Models\ClassDetailModel;
use App\Models\StudentModel;
use App\Models\SubjectModel;
use App\Models\TeacherModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now(),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);
    }
}
