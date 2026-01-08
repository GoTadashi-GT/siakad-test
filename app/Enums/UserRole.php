<?php

namespace App\Enums;

enum UserRole: string
{
    case parent = 'parent';
    case student = 'student';
    case teacher = 'teacher';
    case principal = 'principal';
    case admin = 'admin';
}
