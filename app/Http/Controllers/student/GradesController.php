<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Models\StudentModel;
use App\Models\StudentGradeModel;

class GradesController extends Controller
{
    function index()
    {

        return response()->json([
            'status' => 'success'
            // 'data' => 
        ]);
    }

    private function toLetterGrade(float $avg): string
    {
        return match (true) {
            $avg >= 90 => 'A',
            $avg >= 80 => 'B',
            $avg >= 70 => 'C',
            $avg >= 60 => 'D',
            default    => 'E',
        };
    }

    function get_my_grades(Request $request): JsonResponse
    {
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
        $grades = $grades
            ->groupBy(fn($g) => $g->subject->id)
            ->map(function ($items) {

                $subjectName = $items->first()->subject->name;

                // ambil nilai berdasarkan assignment type
                $midterm = $items
                    ->where('assignment.type', 'exam')
                    ->avg('grade');

                $final = $items
                    ->where('assignment.type', 'project')
                    ->avg('grade');

                $assignment = $items
                    ->whereIn('assignment.type', ['homework', 'quiz'])
                    ->avg('grade');

                // default "-"
                $midtermVal    = $midterm !== null ? round($midterm, 1) : '-';
                $finalVal      = $final !== null ? round($final, 1) : '-';
                $assignmentVal = $assignment !== null ? round($assignment, 1) : '-';

                // hitung average (hanya numeric)
                $numeric = collect([$midterm, $final, $assignment])->filter();

                $average = $numeric->isNotEmpty()
                    ? round($numeric->avg(), 1)
                    : null;

                // konversi ke huruf
                $letterGrade = $average !== null
                    ? $this->toLetterGrade($average)
                    : '-';

                return [
                    'subject'    => $subjectName,
                    'midterm'    => $midtermVal,
                    'final'      => $finalVal,
                    'assignment' => $assignmentVal,
                    'average'    => $average ?? '-',
                    'grade'      => $letterGrade,
                ];
            })
            ->values(); // reset index

        return response()->json([
            'student' => $student,
            'grades'  => $grades,
        ]);
    }
}
