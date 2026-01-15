<?php

namespace Database\Seeders;

use App\Models\SubjectModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        SubjectModel::updateOrCreate(
            [
                'name' => 'Matematika',
                'subject_group' => 'Wajib',
                'weekly_hours' => 4,
                'curriculum' => 'Kurikulum Merdeka',
            ],
        );

        SubjectModel::updateOrCreate(
            [
                'name' => 'Bahasa Indonesia',
                'subject_group' => 'Wajib',
                'weekly_hours' => 3,
                'curriculum' => 'Kurikulum Merdeka',
            ]
        );

        SubjectModel::updateOrCreate(
            [
                'name' => 'Ilmu Pengetahuan Alam',
                'subject_group' => 'Wajib',
                'weekly_hours' => 3,
                'curriculum' => 'Kurikulum Merdeka',
            ]
        );

        SubjectModel::updateOrCreate(
            [
                'name' => 'Ilmu Pengetahuan Sosial',
                'subject_group' => 'Wajib',
                'weekly_hours' => 3,
                'curriculum' => 'Kurikulum Merdeka',
            ]
        );

        SubjectModel::updateOrCreate(
            [
                'name' => 'Seni Budaya',
                'subject_group' => 'Muatan Lokal',
                'weekly_hours' => 2,
                'curriculum' => 'Kurikulum Merdeka',
            ]
        );

        SubjectModel::updateOrCreate(
            [
                'name' => 'Bahasa Jawa',
                'subject_group' => 'Muatan Lokal',
                'weekly_hours' => 2,
                'curriculum' => 'Kurikulum Merdeka',
            ]
        );
    }
}
