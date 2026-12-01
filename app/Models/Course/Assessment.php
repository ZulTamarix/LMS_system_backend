<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Model;

use App\Models\Enrollment\Score;


class Assessment extends Model
{
    protected $table = 'course_assessment'; // 👈 database name
    protected $fillable = [
        'asm_crs_id',
        'asm_title',
        'asm_question_total',
        'asm_timeLimit',
        'asm_status',
        'asm_score'
    ];
    
    public function course()
    {
        return $this->belongsTo(Course::class, 'asm_crs_id');
    }
    public function questions()
    {
        return $this->hasMany(Question::class, 'qst_asm_id', 'id');
    }
    public function score()
    {
        return $this->hasOne(Score::class, 'scr_asm_id', 'id');
    }

}
