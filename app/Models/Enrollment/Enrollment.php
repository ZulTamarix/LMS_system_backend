<?php

namespace App\Models\Enrollment;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course\Course;
use App\Models\User\User;

class Enrollment extends Model
{
    protected $table = 'enrollment'; // 👈 database name
    protected $fillable = [
        'erl_usr_id',
        'erl_crs_id',
        'erl_progress',
        'erl_status'
    ];

    public function certificate()
    {
        return $this->hasOne(Certificate::class, 'crt_erl_id');
    }
    public function course()
    {
        return $this->belongsTo(Course::class, 'erl_crs_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'erl_usr_id', 'id');
    }
    public function payment()
    {
        return $this->hasOne(Payment::class, 'pym_erl_id', 'id');
    }
    public function payments()
    {
        return $this->hasMany(Payment::class, 'pym_erl_id', 'id');
    }
}
