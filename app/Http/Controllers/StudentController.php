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
            'parentChildren.parent.user',
        ])->first();

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'No student data found in database.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $student,
        ]);
    }
    public function updateProfile(Request $request)
    {
        // Gunakan StudentModel, bukan Student
        $student = StudentModel::query()->where('id', 1)->first();

        if (!$student) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        // Ambil data dari request yang sesuai dengan $fillable di model
        $student->update($request->only([
            'full_name',
            'email',
            'phone_number',
            'date_of_birth',
            'home_address',
        ]));

        return response()->json([
            'status' => 'success',
            'data' => $student,
        ]);
    }
}
