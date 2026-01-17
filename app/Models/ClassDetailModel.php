<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassDetailModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel.
     */
    protected $table = 'class_details';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'class_id',
        'academic_id',
        'room_name',
    ];

    /*
     |--------------------------------------------------------------------------
     | Relasi
     |--------------------------------------------------------------------------
     */

    /**
     * Relasi ke SchoolClass.
     * ClassDetail belongsTo SchoolClass
     */
    public function schoolClass()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    /**
     * Relasi ke AcademicDetail.
     * ClassDetail belongsTo AcademicDetail
     */
    public function academicDetail()
    {
        return $this->belongsTo(AcademicDetailModel::class, 'academic_id');
    }
}
