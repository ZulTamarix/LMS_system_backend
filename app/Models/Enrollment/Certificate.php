<?php

namespace App\Models\Enrollment;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $table = 'enrollment_certificate'; // 👈 database name
    protected $fillable = [
        'crt_erl_id',
        'crt_no',
        'crt_date_completed',
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class, 'crt_erl_id');
    }
}
