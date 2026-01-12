<?php

namespace Database\Seeders;

use App\Models\AssignmentModel;
use App\Models\ClassDetailModel;
use App\Models\SubjectModel;
use App\Models\TeacherModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        AssignmentModel::create([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::first()->id,
            'assigned_by' => TeacherModel::first()->id,
            'title' => 'Ulangan Harian 1',
            'description' => 'Bab 1',
            'type' => AssignmentModel::TYPE_EXAM,
            'assigned_date' => now(),
            'due_date' => now()->addDays(7),
        ]);
    }
}
