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
            'student_id' => StudentModel::where('email', 'student1@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now(),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);

        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student1@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now()->subDay(1),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);

        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student1@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now()->subDay(2),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);

        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student1@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now()->subDay(3),
            'status' => AttendanceModel::STATUS_ABSENT,
            'notes' => null,
        ]);

        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student1@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now()->subDay(4),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);

        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student1@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now()->subDay(5),
            'status' => AttendanceModel::STATUS_LATE,
            'notes' => null,
        ]);

        // 
        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student2@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now(),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);

        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student2@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now()->subDay(1),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);

        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student2@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now()->subDay(2),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);

        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student2@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now()->subDay(3),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);

        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student2@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now()->subDay(4),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);

        AttendanceModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'student_id' => StudentModel::where('email', 'student2@example.com')->first()->id,
            'recorded_by' => TeacherModel::first()->id,
            'date' => now()->subDay(5),
            'status' => AttendanceModel::STATUS_PRESENT,
            'notes' => null,
        ]);
    }
}
