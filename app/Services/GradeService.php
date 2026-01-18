<?php

namespace App\Services;

use App\Models\StudentGradeModel;

class GradeService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Convert Numeric Average to Letter Grade.
     */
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

    /**
     * Parse Grades Data into Readable Format.
     */
    function parsedGradesData($grades): object
    {
        return $grades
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
            });
    }

    /**
     * Calculate Grades Average for a given student.
     */
    function calcGradesAverage($student): float
    {
        $grades = StudentGradeModel::with(['subject', 'assignment'])
            ->where('student_id', $student->id)
            ->get();

        if (!$grades) {
            return round(0, 0);
        }

        $parsedGrades = $this->parsedGradesData($grades);
        $average = $parsedGrades
            ->pluck('average')
            ->filter(fn($val) => is_numeric($val))
            ->avg();

        return round($average, 2);
    }
}
