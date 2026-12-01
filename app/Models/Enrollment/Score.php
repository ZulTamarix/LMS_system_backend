<?php

namespace App\Models\Enrollment;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $table = 'enrollment_score'; // 👈 database name
    protected $fillable = [
        'scr_erl_id',
        'scr_asm_id',
        'scr_attempt',
        'scr_score',
        'scr_status'
    ];
}
