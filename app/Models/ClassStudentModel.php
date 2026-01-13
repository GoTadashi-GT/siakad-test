<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassStudentModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel.
     */
    protected $table = 'class_students';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'class_detail_id',
        'student_id',
    ];

    /*
     |--------------------------------------------------------------------------
     | Relasi
     |--------------------------------------------------------------------------
     */

    /**
     * Relasi ke ClassDetail.
     * ClassStudent belongsTo ClassDetail
     */
    public function classDetail()
    {
        return $this->belongsTo(ClassDetailModel::class, 'class_detail_id');
    }

    /**
     * Relasi ke Student.
     * ClassStudent belongsTo Student
     */
    public function student()
    {
        return $this->belongsTo(StudentModel::class, 'student_id');
    }
}
