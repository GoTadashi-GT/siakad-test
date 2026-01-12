<?php

namespace Database\Seeders;

use App\Models\AssignmentModel;
use App\Models\StudentGradeModel;
use App\Models\StudentModel;
use App\Models\SubjectModel;
use App\Models\TeacherModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentGradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        StudentGradeModel::create([
            'student_id' => StudentModel::first()->id,
            'teacher_id' => TeacherModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'assignment_id' => AssignmentModel::first()->id,
            'grade' => 88.50,
        ]);

        // Penggunaan Query Kompleks
        // StudentGrade::with([
        //     'student',
        //     'subject',
        //     'assignment',
        //     'teacher',
        // ])->where('student_id', $id)->get();
    }
}
