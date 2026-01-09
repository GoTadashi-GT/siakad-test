<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    // Important: Tell Laravel which table to use if the name isn't "parent_models"
    protected $table = 'parents';

    protected $fillable = ['user_id', 'full_name', 'phone_number'];
}
