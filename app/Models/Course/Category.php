<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'course_category'; // 👈 database name
    protected $fillable = [
        'cat_name'
    ];


}