<?php

namespace App\Models\Support;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Exam extends Model
{
    use HasFactory;

    protected $table = 'quiz';
    protected $primaryKey = 'quid';
    public $timestamps = false;

    protected $fillable = [
        'quiz_name',
        'description',
        'start_date',
        'end_date',
        'qids',
        'noq',
        'correct_score',
        'incorrect_score',
        'duration',
        'maximum_attempts',
        'pass_percentage',
        'view_answer',
        'question_selection',
        'school_id',
    ];

    public function setAttribute($key, $value)
    {
        if (in_array($key, ['quiz_name', 'description']) && $value) {
            $value = strtoupper($value);
        }

        return parent::setAttribute($key, $value);
    }

    public function getStartDateAttribute($value)
    {
        return Carbon::createFromTimestamp($value)->setTimezone('Africa/Lagos')->format('d-M-Y H:i:s');
    }

    public function getEndDateAttribute($value)
    {
        return Carbon::createFromTimestamp($value)->setTimezone('Africa/Lagos')->format('d-M-Y H:i:s');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'exam_subject', 'exam_id', 'subject_id')
            ->withPivot('no_of_questions', 'qids');
    }

    public function examStudents()
    {
        return $this->hasMany(ExamStudent::class, 'quid', 'quid');
    }

    public function getStudentCountAttribute()
    {
        return $this->examStudents()->count();
    }
}
