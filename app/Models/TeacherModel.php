<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel (karena tidak mengikuti konvensi plural Laravel).
     */
    protected $table = 'teacher';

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
    ];

    /**
     * Casting tipe data.
     */
    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Relasi ke tabel users.
     * Teacher belongsTo User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
