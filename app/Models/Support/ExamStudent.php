<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamStudent extends Model
{
    use HasFactory;

    protected $table = 'exam_students';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'quid',
        'studentId',
        'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'studentId', 'uid');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'quid', 'quid');
    }
}
