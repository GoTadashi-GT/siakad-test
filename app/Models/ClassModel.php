<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel (tidak mengikuti konvensi plural Laravel).
     */
    protected $table = 'class';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'homeroom_teacher',
        'class_grade',
        'max_student_count',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'max_student_count' => 'integer',
    ];

    /*
     |--------------------------------------------------------------------------
     | Relasi
     |--------------------------------------------------------------------------
     */

    /**
     * Wali kelas (homeroom teacher).
     * SchoolClass belongsTo Teacher
     */
    public function homeroomTeacher()
    {
        return $this->belongsTo(TeacherModel::class, 'homeroom_teacher');
    }

    /**
     * Relasi ke Subject (many-to-many).
     * Pivot contoh: class_subject
     */
    // public function subjects()
    // {
    //     return $this->belongsToMany(Subject::class, 'class_subject');
    // }

    /**
 * Relasi ke Student (many-to-many).
 * Pivot contoh: class_student
 */
    // public function students()
    // {
    //     return $this->belongsToMany(Student::class, 'class_student');
    // }
}
