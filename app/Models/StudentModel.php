<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel (karena tidak mengikuti konvensi plural Laravel).
     */
    protected $table = 'student';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'gender',
        'place_of_birth',
        'date_of_birth',
        'phone_number',
        'home_address',
        'entry_year',
        'guardian_name',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'entry_year'    => 'integer',
    ];

    /**
     * Relasi ke tabel users.
     * Student belongsTo User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parentChildren()
    {
        return $this->hasMany(ParentChildrenModel::class, 'student_id');
    }
}
