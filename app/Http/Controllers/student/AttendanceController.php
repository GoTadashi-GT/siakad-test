<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\AttendanceModel;
use App\Models\SubjectModel;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\JsonResponse;

class AttendanceController extends Controller
{
    /**
     * Get My Attendance Records
     */
    function get_my_attendance(
        Request $request,
        AttendanceService $attendanceService
    ): JsonResponse {
        $user = $request->user();
        $student = $user->student;

        if (!$student) {
            return response()->json([
                'message' => 'Student record not found for the authenticated user.',
            ], 404);
        }

        $attendanceRecords = AttendanceModel::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->get();

        if ($attendanceRecords->isEmpty()) {
            return response()->json([
                'message' => 'No attendance records found for the student.',
            ], 404);
        }

        // $counts = $this->countAttendanceStatuses($attendanceRecords);
        // $attendanceRate = $this->countAttendanceRate($student);
        $counts = $attendanceService->countAttendanceStatuses($attendanceRecords);
        $attendanceRate = $attendanceService->countAttendanceRate($student);
        // $attendanceRate = (
        //     ($counts['present'] + $counts['late']) / $attendanceRecords->count()
        // ) * 100;

        return response()->json([
            'attendance_rate' => $attendanceRate,
            'attendance_count' => $counts,
            'attendance' => $this->parsedAttendanceData($attendanceRecords),
        ], 200);
    }

    /**
     * Parse Attendance Data into Readable Format.
     */
    private function parsedAttendanceData($attendanceRecords): object
    {
        return $attendanceRecords->map(function ($record) {
            return [
                'date' => Carbon::parse($record->date)->format('d M Y'),
                'day' => Carbon::parse($record->date)->format('l'),
                'subject' => SubjectModel::find($record->subject_id)?->name ?? '?',
                'status' => Str::ucfirst($record->status),
                // H:i:s format output = 14:30:00
                // H:i format output = 14:30
                // H:i A format output = 14:30 PM
                'timestamp' => $record->updated_at
                    ->setTimezone('Asia/Jakarta')
                    ->format('H:i'),
            ];
        });
    }
}
