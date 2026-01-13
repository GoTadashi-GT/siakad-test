<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicDetailModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel (tidak mengikuti konvensi plural Laravel).
     */
    protected $table = 'academic_detail';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'academic_year',
        'semester',
        'curriculum',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'academic_year' => 'integer',
    ];

    /*
     |--------------------------------------------------------------------------
     | Konstanta domain (best practice)
     |--------------------------------------------------------------------------
     */
    public const SEMESTER_ODD  = 'odd';
    public const SEMESTER_EVEN = 'even';

    /*
     |--------------------------------------------------------------------------
     | Relasi (opsional – tergantung desain lanjutan)
     |--------------------------------------------------------------------------
     */

    /**
     * AcademicDetail memiliki banyak ClassDetail / ClassAcademic.
     * (contoh tabel lanjutan)
     */
    // public function classDetails()
    // {
    //     return $this->hasMany(ClassDetail::class);
    // }
}
