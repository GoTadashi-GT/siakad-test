<?php

namespace Database\Seeders;

use App\Models\ClassStudentModel;
use App\Models\ClassDetailModel;
use App\Models\StudentModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        ClassStudentModel::create([
            'class_detail_id' => ClassDetailModel::first()->id,
            'student_id' => StudentModel::first()->id,
        ]);
    }
}
