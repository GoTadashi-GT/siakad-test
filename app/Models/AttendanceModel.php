<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel (tidak mengikuti konvensi plural Laravel).
     */
    protected $table = 'attendance';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'class_detail_id',
        'subject_id',
        'student_id',
        'recorded_by',
        'date',
        'status',
        'notes',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'date' => 'datetime',
    ];

    /*
     |--------------------------------------------------------------------------
     | Konstanta domain (status kehadiran)
     |--------------------------------------------------------------------------
     */
    public const STATUS_PRESENT  = 'present';
    public const STATUS_SICK     = 'sick';
    public const STATUS_ABSENT   = 'absent';
    public const STATUS_LATE     = 'late';
    public const STATUS_EXCUSED  = 'excused';

    /*
     |--------------------------------------------------------------------------
     | Relasi
     |--------------------------------------------------------------------------
     */

    /**
     * Kehadiran terkait dengan ClassDetail.
     */
    public function classDetail()
    {
        return $this->belongsTo(ClassDetailModel::class, 'class_detail_id');
    }

    /**
     * Mata pelajaran.
     */
    public function subject()
    {
        return $this->belongsTo(SubjectModel::class, 'subject_id');
    }

    /**
     * Siswa.
     */
    public function student()
    {
        return $this->belongsTo(StudentModel::class, 'student_id');
    }

    /**
     * Guru yang mencatat kehadiran.
     */
    public function recordedBy()
    {
        return $this->belongsTo(TeacherModel::class, 'recorded_by');
    }
}
