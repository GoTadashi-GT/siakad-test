<?php

namespace App\Http\Controllers;

use App\Models\StudentModel;
use App\Services\AttendanceService;
use App\Services\GradeService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Get student profile data based on logged in user.
     */
    public function getProfile(): JsonResponse
    {
        // 1. Ambil ID user yang sedang login
        $user = Auth::user();

        $student = \App\Models\StudentModel::with('parentChildren.parent')
            ->where('user_id', $user->id)
            ->first();

        return response()->json([
            'status' => 'success',
            'data'   => $student,
        ]);
    }

    /**
     * Update student profile data for the logged in user.
     */
    // app/Http/Controllers/StudentController.php

    public function updateProfile(Request $request)
    {
        // Mengambil user yang sedang login via Sanctum
        $user = $request->user();

        // Mencari data student yang terhubung dengan user tersebut
        $student = \App\Models\StudentModel::where('user_id', $user->id)->first();

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Student data not found',
            ], 404);
        }

        // Validasi input (Tanpa guardian_name sesuai permintaan)
        $validated = $request->validate([
            'full_name'    => 'required|string|max:255',
            'email'        => 'required|email|unique:student,email,' . $student->id,
            'phone_number' => 'nullable|string|max:20',
            'home_address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);

        $student->update($validated);
        $student->load('parentChildren.parent');
        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully',
            'data'   => $student,
        ]);
    }
    //to get schedule
    public function getSchedule(Request $request)
    {
        $user = $request->user();

        // 1. Cari data murid berdasarkan user yang login
        $student = \App\Models\StudentModel::where('user_id', $user->id)->first();

        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        $classStudent = \DB::table('class_students')
            ->where('student_id', $student->id)
            ->first();

        if (!$classStudent) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        // 3. Ambil jadwal berdasarkan class_detail_id tersebut
        $schedules = \App\Models\ClassScheduleModel::with(['subject', 'teacher', 'class_detail'])
            ->where('class_detail_id', $classStudent->class_detail_id)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $schedules,
        ]);
    }

    public function getDashboardData(
        Request $request,
        AttendanceService $attendanceService,
        GradeService $gradeService
    ): JsonResponse {
        $user = $request->user();
        $student = StudentModel::where('user_id', $user->id)->firstOrFail();


        // ambil data kehadiran
        $attendanceSummary = $attendanceService->countAttendanceRate($student);

        // ambil data nilai
        $averageGrades = $gradeService->calcGradesAverage($student);

        return response()->json([
            'attendance_rate' => $attendanceSummary,
            'average_grades' => $averageGrades,
        ], 200);
    }
}
