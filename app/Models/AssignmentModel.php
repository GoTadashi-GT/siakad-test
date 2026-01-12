<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel.
     */
    protected $table = 'assignments';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'class_detail_id',
        'subject_id',
        'assigned_by',
        'title',
        'description',
        'type',
        'assigned_date',
        'due_date',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'assigned_date' => 'date',
        'due_date'      => 'date',
    ];

    /*
     |--------------------------------------------------------------------------
     | Konstanta domain (jenis tugas)
     |--------------------------------------------------------------------------
     */
    public const TYPE_HOMEWORK = 'homework';
    public const TYPE_PROJECT  = 'project';
    public const TYPE_EXAM     = 'exam';
    public const TYPE_QUIZ     = 'quiz';

    /*
     |--------------------------------------------------------------------------
     | Relasi
     |--------------------------------------------------------------------------
     */

    /**
     * Assignment milik satu ClassDetail.
     */
    public function classDetail()
    {
        return $this->belongsTo(ClassDetailModel::class, 'class_detail_id');
    }

    /**
     * Assignment untuk satu Subject.
     */
    public function subject()
    {
        return $this->belongsTo(SubjectModel::class, 'subject_id');
    }

    /**
     * Guru yang memberikan tugas.
     */
    public function assignedBy()
    {
        return $this->belongsTo(TeacherModel::class, 'assigned_by');
    }
}
