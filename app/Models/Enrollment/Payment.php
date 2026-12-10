<?php

namespace App\Models\Enrollment;

use App\Models\Course\Assessment;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'enrollment_payment'; // 👈 database name
    protected $fillable = [
        'pym_erl_id',
        'pym_asm_id',
        'pym_price',
        'pym_status',
        'pym_reason',
        'pym_payment_method',
        'pym_payment_no',
        'pym_payment_date',
        'pym_payment_time',
    ];
    
    public function assessment()
    {
        return $this->hasOne(Assessment::class, 'id', 'pym_asm_id');
    }
    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class, 'pym_erl_id', 'id');
    }
    

}
