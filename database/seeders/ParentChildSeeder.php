<?php

namespace Database\Seeders;

use App\Models\ParentChildrenModel;
use App\Models\StudentModel;
use App\Models\ParentModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParentChildSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        ParentChildrenModel::updateOrCreate([
            'parent_id' => ParentModel::first()->id,
            'student_id' => StudentModel::first()->id,
        ]);
    }
}
