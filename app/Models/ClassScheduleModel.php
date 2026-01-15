<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassScheduleModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel.
     */
    protected $table = 'class_schedules';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'class_detail_id',
        'subject_id',
        'teacher_id',
        'day',
        'start_time',
        'end_time',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time'   => 'datetime:H:i',
    ];

    /*
     |--------------------------------------------------------------------------
     | Konstanta domain (hari belajar)
     |--------------------------------------------------------------------------
     */
    public const DAY_MONDAY    = 'monday';
    public const DAY_TUESDAY   = 'tuesday';
    public const DAY_WEDNESDAY = 'wednesday';
    public const DAY_THURSDAY  = 'thursday';
    public const DAY_FRIDAY    = 'friday';
    public const DAY_SATURDAY  = 'saturday';

    /*
     |--------------------------------------------------------------------------
     | Relasi
     |--------------------------------------------------------------------------
     */

    /**
     * Jadwal milik satu ClassDetail.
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

    public function class_detail()
    {
        return $this->belongsTo(ClassDetailModel::class, 'class_detail_id');
    }

    /**
     * Guru pengajar.
     */
    public function teacher()
    {
        return $this->belongsTo(TeacherModel::class, 'teacher_id');
    }
}
