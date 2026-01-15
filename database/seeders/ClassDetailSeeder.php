<?php

namespace Database\Seeders;

use App\Models\AcademicDetailModel;
use App\Models\ClassDetailModel;
use App\Models\ClassModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        ClassDetailModel::updateOrCreate([
            'class_id' => ClassModel::first()->id,
            'academic_id' => AcademicDetailModel::first()->id,
        ]);

        // query terstruktur:
        // $classDetail = ClassDetailModel::with([
        //     'schoolClass.homeroomTeacher',
        //     'academicDetail'
        // ])->first();
    }
}
