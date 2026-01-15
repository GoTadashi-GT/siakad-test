<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentModel;
use App\Models\ClassScheduleModel;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Pastikan memanggil query builder dengan benar
        $student = StudentModel::where('user_id', auth()->id())->first();

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data student tidak ditemukan untuk user ini.',
            ], 404);
        }

        // 2. Ambil jadwal hanya untuk kelas (class_id) milik student tersebut
        $schedules = ClassScheduleModel::with(['subject', 'teacher', 'class_detail'])
                    ->where('class_detail_id', $student->class_id)
                    ->get();

        return response()->json([
            'status' => 'success',
            'data' => $schedules,
        ]);
    }
}
