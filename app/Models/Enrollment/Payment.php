<?php

namespace App\Models\Enrollment;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'enrollment_payment'; // 👈 database name
    protected $fillable = [
        'pym_erl_id',
        'pym_price',
        'pym_paymentMethod',
        'pym_paymentNo',
        'pym_paymentDate',
        'pym_paymentTime',
    ];
}
