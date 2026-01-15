<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\ClassScheduleModel; // Pastikan nama model sesuai
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        // Mengambil jadwal + relasi subject, teacher, dan classDetail
        $schedules = ClassScheduleModel::with(['subject', 'teacher', 'class_detail'])->get();
        $schedules = ClassScheduleModel::with(['subject', 'teacher'])->get();
        return response()->json([
            'status' => 'success',
            'data' => $schedules,
        ]);
    }
    //
}
