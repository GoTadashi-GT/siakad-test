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
        SubjectModel::create([
            'name' => 'Matematika',
            'subject_group' => 'Wajib',
            'weekly_hours' => 4,
            'curriculum' => 'Kurikulum Merdeka',
        ]);
    }
}
