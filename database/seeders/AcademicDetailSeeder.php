<?php

namespace Database\Seeders;

use App\Models\AcademicDetailModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AcademicDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        AcademicDetailModel::updateOrCreate([
            'academic_year' => 2024,
            'semester' => AcademicDetailModel::SEMESTER_ODD,
            'curriculum' => 'Kurikulum Merdeka',
        ]);
    }
}
