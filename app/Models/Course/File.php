<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Model;

use App\Models\Enrollment\Material;

class File extends Model
{
    protected $table = 'course_file'; // 👈 database name
    protected $fillable = [
        'fil_crs_id',
        'fil_file',
        'fil_order',
        'fil_title',
        'fil_description',
        'fil_type',
        'fil_size',
        'fil_duration',
        'fil_isRequired',
        'fil_status'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'fil_crs_id', 'id');
    }
    
    public function material()
    {
        return $this->hasOne(Material::class, 'mat_fil_id', 'id');
    }

}
