<?php

namespace App\Models\Enrollment;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $table = 'enrollment'; // 👈 database name
    protected $fillable = [
        'erl_usr_id',
        'erl_crs_id',
        'erl_progress',
        'erl_status'
    ];
}
