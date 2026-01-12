<?php

namespace Database\Seeders;

use App\Models\ClassModel;
use App\Models\TeacherModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $teacher = TeacherModel::first();

        ClassModel::create([
            'homeroom_teacher' => $teacher->id,
            'class_grade' => 'VII-A',
            'max_student_count' => 32,
        ]);
    }
}
