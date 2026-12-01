<?php

namespace App\Models\Enrollment;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table = 'enrollment_material'; // 👈 database name
    protected $fillable = [
        'mat_erl_id',
        'mat_fil_id',
        'mat_status',
    ];
}
