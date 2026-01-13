<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentChildrenModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel.
     */
    protected $table = 'parent_children';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'parent_id',
        'student_id',
    ];

    /*
     |--------------------------------------------------------------------------
     | Relasi
     |--------------------------------------------------------------------------
     */

    /**
     * Relasi ke Parent (orang tua).
     */
    public function parent()
    {
        return $this->belongsTo(ParentModel::class, 'parent_id');
    }

    /**
     * Relasi ke Student (anak).
     */
    public function student()
    {
        return $this->belongsTo(StudentModel::class, 'student_id');
    }
}
