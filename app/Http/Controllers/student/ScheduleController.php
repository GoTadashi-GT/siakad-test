<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\ClassScheduleModel; // Pastikan nama model sesuai
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        // Pastikan 'class_detail' (snake_case) sesuai dengan nama fungsi di Model kamu
        $schedules = ClassScheduleModel::with(['subject', 'teacher', 'class_detail'])->get();
        return response()->json([
            'status' => 'success',
            'data' => $schedules,
        ]);
    }
    //
}
