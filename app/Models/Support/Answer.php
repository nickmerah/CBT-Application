<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Answer extends Model
{
    use HasFactory;

    protected $table = 'answers';
    protected $primaryKey = 'aid';
    public $timestamps = false;

    protected $fillable = [
        'qid',
        'q_option',
        'uid',
        'score_u',
        'rid',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'uid', 'uid');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'qid', 'qid');
    }

    public static function getSavedAnswers($rid)
    {
        return static::where('rid', $rid)->get()->toArray();
    }
}
