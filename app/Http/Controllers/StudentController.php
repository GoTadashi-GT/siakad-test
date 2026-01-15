<?php

namespace App\Http\Controllers;

use App\Models\StudentModel;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Get student profile data based on logged in user.
     */
    public function getProfile(): JsonResponse
    {
        // 1. Ambil ID user yang sedang login
        $user = Auth::user();

        // 2. Cari data student yang memiliki user_id tersebut
        $student = StudentModel::with([
            'user',
            'parentChildren.parent.user',
        ])->where('user_id', $user->id)->first();

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Profile data not found for this user.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $student,
        ]);
    }

    /**
     * Update student profile data for the logged in user.
     */
    public function update(Request $request)
    {
        // Ambil user yang sedang login
        $user = $request->user();

        // Cari data student berdasarkan user_id
        $student = StudentModel::where('user_id', $user->id)->first();

        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        // Validasi data yang masuk
        $validated = $request->validate([
            'full_name'    => 'required|string|max:255',
            'email'        => 'required|email|unique:student,email,' . $student->id,
            'phone_number' => 'nullable|string|max:20',
            'home_address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);

        // Update data
        $student->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully',
            'data'   => $student,
        ]);
    }
}
