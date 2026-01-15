<?php

namespace App\Http\Controllers;

use App\Models\ClassDetailModel;
use App\Models\ClassModel;
use App\Models\ClassStudentModel;
use App\Models\User;
use App\Models\StudentModel;
use App\Models\TeacherModel;
use App\Models\ParentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function me(Request $request)
    {
        $role = $request->user()->role;

        if (in_array($role, ['teacher', 'student', 'parent'])) {
            $app = 'App\\Models\\';
            $user = App($app . Str::ucfirst($role . 'Model'))::where('user_id', $request->user()->id)->first();

            if (!$user) {
                return response()->json([
                    'message' => 'User data not found'
                ], 404);
            }

            $userData = $this->userData($user, $role);
        } else {
            $userData = $this->userData($request->user());
        }

        return response()->json([
            'user' => $userData,
        ]);
    }

    private function userData($user, $addRole = '')
    {
        $role = $user->role ?? $addRole;
        if ($role === 'admin') {
            $userRole = 'System Administrator';
        } else if ($role === 'teacher') {
            $userRole = 'Teacher';
        } else if ($role === 'student') {
            $student = StudentModel::where('user_id', $user->id)->firstOrFail();
            $classDetails = ClassStudentModel::where('student_id', $student->id)->first();
            $classDetail = ClassDetailModel::where('id', $classDetails->class_detail_id)->first();
            $class = ClassModel::where('id', $classDetail->class_id)->first();

            $userRole = 'Student - Class ' . ($class->class_grade ?? '');
        } else if ($role === 'parent') {
            $userRole = 'Parent';
        } else if ($role === 'principal') {
            $userRole = 'School Principal';
        } else {
            $userRole = 'User';
        }

        return [
            'name'     => $user->full_name,
            'initials' => implode('', array_map(function ($k) {
                return Str::substr($k, 0, 1); // Menggunakan Str::substr dari Laravel
            }, explode(' ', $user->full_name))),
            'email'    => $user->email,
            'role'     => $role,
            'userRole' => $userRole,
        ];
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required', // username or email
            'password' => 'required',
            'role'     => 'required'
        ]);

        $user = User::where('email', $request->login)
            ->orWhere('username', $request->login)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        } else if ($user->role != $request->role) {
            return response()->json([
                'message' => 'Invalid role'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login success',
            'token'   => $token,
            'user'    => [
                'username' => $user->username,
                'email'    => $user->email,
                'role'     => $user->role,
            ],
            'redirect_url' => '/' . $user->role . '/dashboard'
        ]);
    }

    public function logout(Request $request)
    {
        // return response()->json([
        //     'message' => 'Logout success'
        // ]);

        // $request->user()->tokens()->delete();
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout success'
        ]);
    }
}
