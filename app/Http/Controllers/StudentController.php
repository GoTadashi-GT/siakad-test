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

        // Update hanya field yang ada di $fillable (image_952e50.png)
        $student->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully',
            'data'   => $student,
        ]);
    }
}
