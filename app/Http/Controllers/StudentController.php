<?php

namespace App\Http\Controllers;

use App\Models\StudentModel;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    /**
     * Get student profile data with relations for testing.
     */
    public function getProfile(): JsonResponse
    {
        // Fetch the first student with their parents and user account details
        // $student = Student::with(['user', 'parent'])->first();
        $student = StudentModel::with([
            'user',
            'parentChildren.parent.user'
        ])->first();

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'No student data found in database.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $student
        ]);
    }
}
