<?php

namespace App\Models\Enrollment;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'enrollment_payment'; // 👈 database name
    protected $fillable = [
        'pym_erl_id',
        'pym_price',
        'pym_status',
        'pym_reason',
        'pym_payment_method',
        'pym_payment_no',
        'pym_payment_date',
        'pym_payment_time',
    ];
}
