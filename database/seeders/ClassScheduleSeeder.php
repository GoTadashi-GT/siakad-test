<?php

namespace Database\Seeders;

use App\Models\ClassScheduleModel;
use App\Models\ClassDetailModel;
use App\Models\SubjectModel;
use App\Models\TeacherModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        ClassScheduleModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::where('name', 'Matematika')->first()->id,
            'teacher_id' => TeacherModel::first()->id,
            'day' => ClassScheduleModel::DAY_MONDAY,
            'start_time' => '07:30',
            'end_time' => '09:00',
        ]);

        ClassScheduleModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::where('name', 'Ilmu Pengetahuan Alam')->first()->id,
            'teacher_id' => TeacherModel::first()->id,
            'day' => ClassScheduleModel::DAY_MONDAY,
            'start_time' => '09:00',
            'end_time' => '11:00',
        ]);

        ClassScheduleModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::where('name', 'Bahasa Jawa')->first()->id,
            'teacher_id' => TeacherModel::first()->id,
            'day' => ClassScheduleModel::DAY_MONDAY,
            'start_time' => '11:00',
            'end_time' => '12:00',
        ]);

        ClassScheduleModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::where('name', 'Ilmu Pengetahuan Sosial')->first()->id,
            'teacher_id' => TeacherModel::first()->id,
            'day' => ClassScheduleModel::DAY_MONDAY,
            'start_time' => '13:00',
            'end_time' => '15:00',
        ]);

        //
        ClassScheduleModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::where('name', 'Seni Budaya')->first()->id,
            'teacher_id' => TeacherModel::first()->id,
            'day' => ClassScheduleModel::DAY_TUESDAY,
            'start_time' => '07:30',
            'end_time' => '09:00',
        ]);

        ClassScheduleModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::where('name', 'Ilmu Pengetahuan Sosial')->first()->id,
            'teacher_id' => TeacherModel::first()->id,
            'day' => ClassScheduleModel::DAY_TUESDAY,
            'start_time' => '09:00',
            'end_time' => '11:00',
        ]);

        ClassScheduleModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::where('name', 'Matematika')->first()->id,
            'teacher_id' => TeacherModel::first()->id,
            'day' => ClassScheduleModel::DAY_TUESDAY,
            'start_time' => '11:00',
            'end_time' => '12:00',
        ]);

        ClassScheduleModel::updateOrCreate([
            'class_detail_id' => ClassDetailModel::first()->id,
            'subject_id' => SubjectModel::where('name', 'Bahasa Indonesia')->first()->id,
            'teacher_id' => TeacherModel::first()->id,
            'day' => ClassScheduleModel::DAY_TUESDAY,
            'start_time' => '13:00',
            'end_time' => '15:00',
        ]);
    }
}
