<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubjectModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel (karena tidak mengikuti konvensi plural Laravel).
     */
    protected $table = 'subject';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'name',
        'subject_group',
        'weekly_hours',
        'curriculum',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'weekly_hours' => 'integer',
    ];

    /*
     |--------------------------------------------------------------------------
     | Relasi (opsional, tergantung desain lanjutan)
     |--------------------------------------------------------------------------
     */

    /**
     * Subject diajar oleh banyak Teacher.
     * (many-to-many)
     *
     * Contoh pivot: subject_teacher
     */
    // public function teachers()
    // {
    //     return $this->belongsToMany(Teacher::class, 'subject_teacher');
    // }

    /**
 * Subject dimiliki oleh banyak Class.
 * (many-to-many)
 *
 * Contoh pivot: class_subject
 */
    // public function classes()
    // {
    //     return $this->belongsToMany(SchoolClass::class, 'class_subject');
    // }
}
