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
    public function updateProfile(Request $request): JsonResponse
    {
        // 1. Ambil ID user yang login agar tidak mengupdate ID 1 milik orang lain
        $user = Auth::user();

        // 2. Cari data student milik user tersebut
        $student = StudentModel::where('user_id', $user->id)->first();

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        // 3. Update data sesuai request
        $student->update($request->only([
            'full_name',
            'phone_number',
            'date_of_birth',
            'home_address',
        ]));

        // Catatan: Jika email ada di tabel 'users', kamu perlu update model User secara terpisah.
        // Jika email ada di tabel 'students', biarkan seperti di atas.

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully',
            'data' => $student,
        ]);
    }
}
