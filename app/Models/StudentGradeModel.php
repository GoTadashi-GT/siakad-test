<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentGradeModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel.
     */
    protected $table = 'student_grades';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'student_id',
        'teacher_id',
        'subject_id',
        'assignment_id',
        'grade',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'grade' => 'decimal:2',
    ];

    /*
     |--------------------------------------------------------------------------
     | Relasi
     |--------------------------------------------------------------------------
     */

    /**
     * Nilai milik satu Student.
     */
    public function student()
    {
        return $this->belongsTo(StudentModel::class, 'student_id');
    }

    /**
     * Guru penilai.
     */
    public function teacher()
    {
        return $this->belongsTo(TeacherModel::class, 'teacher_id');
    }

    /**
     * Mata pelajaran.
     */
    public function subject()
    {
        return $this->belongsTo(SubjectModel::class, 'subject_id');
    }

    /**
     * Tugas / ujian / kuis.
     */
    public function assignment()
    {
        return $this->belongsTo(AssignmentModel::class, 'assignment_id');
    }
}
