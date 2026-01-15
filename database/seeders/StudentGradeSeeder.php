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
        StudentGradeModel::updateOrCreate(
            [
                'student_id' => StudentModel::first()->id,
                'teacher_id' => TeacherModel::first()->id,
                'subject_id' => SubjectModel::where('name', 'Matematika')->first()->id,
                'assignment_id' => AssignmentModel::where('title', 'Ulangan Harian 1')->first()->id,
                'grade' => 88.50,
            ],
        );

        StudentGradeModel::updateOrCreate(
            [
                'student_id' => StudentModel::first()->id,
                'teacher_id' => TeacherModel::first()->id,
                'subject_id' => SubjectModel::where('name', 'Matematika')->first()->id,
                'assignment_id' => AssignmentModel::where('title', 'Ulangan Harian 2')->first()->id,
                'grade' => 90.00,
            ]
        );

        StudentGradeModel::updateOrCreate(
            [
                'student_id' => StudentModel::first()->id,
                'teacher_id' => TeacherModel::first()->id,
                'subject_id' => SubjectModel::where('name', 'Matematika')->first()->id,
                'assignment_id' => AssignmentModel::where('title', 'Pekerjaan Rumah 1')->first()->id,
                'grade' => 85.00,
            ]
        );

        StudentGradeModel::updateOrCreate(
            [
                'student_id' => StudentModel::first()->id,
                'teacher_id' => TeacherModel::first()->id,
                'subject_id' => SubjectModel::where('name', 'Ilmu Pengetahuan Alam')->first()->id,
                'assignment_id' => AssignmentModel::where('title', 'Ulangan Harian 1')->first()->id,
                'grade' => 88.50,
            ],
        );

        StudentGradeModel::updateOrCreate(
            [
                'student_id' => StudentModel::where('email', 'student2@example.com')->first()->id,
                'teacher_id' => TeacherModel::first()->id,
                'subject_id' => SubjectModel::where('name', 'Matematika')->first()->id,
                'assignment_id' => AssignmentModel::where('title', 'Ulangan Harian 1')->first()->id,
                'grade' => 98.50,
            ],
        );

        StudentGradeModel::updateOrCreate(
            [
                'student_id' => StudentModel::where('email', 'student2@example.com')->first()->id,
                'teacher_id' => TeacherModel::first()->id,
                'subject_id' => SubjectModel::where('name', 'Matematika')->first()->id,
                'assignment_id' => AssignmentModel::where('title', 'Ulangan Harian 2')->first()->id,
                'grade' => 96.00,
            ]
        );

        StudentGradeModel::updateOrCreate(
            [
                'student_id' => StudentModel::where('email', 'student2@example.com')->first()->id,
                'teacher_id' => TeacherModel::first()->id,
                'subject_id' => SubjectModel::where('name', 'Matematika')->first()->id,
                'assignment_id' => AssignmentModel::where('title', 'Pekerjaan Rumah 1')->first()->id,
                'grade' => 100.00,
            ]
        );

        StudentGradeModel::updateOrCreate(
            [
                'student_id' => StudentModel::where('email', 'student2@example.com')->first()->id,
                'teacher_id' => TeacherModel::first()->id,
                'subject_id' => SubjectModel::where('name', 'Ilmu Pengetahuan Alam')->first()->id,
                'assignment_id' => AssignmentModel::where('title', 'Ulangan Harian 1')->first()->id,
                'grade' => 88.50,
            ],
        );

        // Penggunaan Query Kompleks
        // StudentGrade::with([
        //     'student',
        //     'subject',
        //     'assignment',
        //     'teacher',
        // ])->where('student_id', $id)->get();
    }
}
