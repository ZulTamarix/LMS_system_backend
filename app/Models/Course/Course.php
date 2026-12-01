<?php

namespace App\Models\Course;

use App\Models\Enrollment\Enrollment;
use Illuminate\Database\Eloquent\Model;


class Course extends Model
{
    protected $table = 'course'; // 👈 database name
    protected $fillable = [
        'crs_title',
        'crs_code',
        'crs_category',
        'crs_description',
        'crs_thumbnail',
        'crs_type',
        'crs_isPaid',
        'crs_price',
        'crs_duration',
        'crs_status',
    ];


    public function files()
    {
        return $this->hasMany(File::class, 'fil_crs_id', 'id');
    }
    public function enrollment()
    {
        return $this->hasOne(Enrollment::class, 'erl_crs_id', 'id');
    }
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'erl_crs_id', 'id');
    }
}