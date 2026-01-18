<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Models\StudentModel;
use App\Models\StudentGradeModel;
use App\Services\GradeService;

class GradesController extends Controller
{
    /**
     * Get My Grades
     */
    function get_my_grades(
        Request $request,
        GradeService $gradeService
    ): JsonResponse {
        $user = $request->user();

        if ($user->role !== 'student') {
            return response()->json([
                'message' => 'Forbidden'
            ], 403);
        }

        $student = StudentModel::where('user_id', $user->id)->firstOrFail();

        $grades = StudentGradeModel::with(['subject', 'assignment'])
            ->where('student_id', $student->id)
            ->get();

        if (!$grades) {
            return response()->json([
                'status' => 'error',
                'message' => 'No grades data found for the student.'
            ], 404);
        }

        // Transform data sesuai kebutuhan frontend V1.0 (Success)
        // $grades = $grades->map(function ($grade) {
        //     return [
        //         'subject' => $grade->subject->name,
        //         'assignment' => $grade->assignment->title,
        //         'grade' => $grade->grade,
        //     ];
        // });

        // Transform data sesuai kebutuhan frontend V2.0 (Success)
        $grades = $gradeService->parsedGradesData($grades)->values(); // reset index
        $overallGPA = $grades
            ->pluck('average')
            ->filter(fn($val) => is_numeric($val))
            ->avg();

        return response()->json([
            'student' => $student,
            'grades'  => $grades,
            'overallGPA' => round($overallGPA, 2),
        ], 200);
    }
}
