<?php

namespace App\Services;

use App\Models\AttendanceModel;

class AttendanceService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Count Attendance Statuses for a given set of attendance records.
     */
    function countAttendanceStatuses($attendanceRecords): array
    {
        return [
            // 'present' => $attendanceRecords->whereIn('status', ['present', 'late'])->count(),
            'present' => $attendanceRecords->where('status', 'present')->count(),
            'absent' => $attendanceRecords->where('status', 'absent')->count(),
            'sick' => $attendanceRecords->where('status', 'sick')->count(),
            'late' => $attendanceRecords->where('status', 'late')->count(),
            'excused' => $attendanceRecords->where('status', 'excused')->count(),
        ];
    }

    /**
     * Count Attendance Rate for a given student.
     * Usage for other controllers.
     * Dashboard for example.
     */
    function countAttendanceRate($student): float
    {
        $attendanceRecords = AttendanceModel::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->get();

        if ($attendanceRecords->isEmpty()) {
            return round(0, 0);
        }

        $counts = $this->countAttendanceStatuses($attendanceRecords);

        $attendanceRate = (
            ($counts['present'] + $counts['late']) / $attendanceRecords->count()
        ) * 100;

        return round($attendanceRate, 2);
    }
}
