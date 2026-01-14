<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    use HasFactory;

    /**
     * Nama tabel (tidak mengikuti konvensi plural Laravel).
     */
    protected $table = 'parent';

    /**
     * Kolom yang dapat di–mass assign.
     */
    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'gender',
        'phone_number',
        'home_address',
    ];

    /**
     * Relasi ke tabel users.
     * Parent belongsTo User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parentChildren()
    {
        return $this->hasMany(ParentChildrenModel::class, 'parent_id');
    }
}
