<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $table = 'qbank';
    protected $primaryKey = 'qid';
    public $timestamps = false;

    protected $fillable = [
        'question_type',
        'question',
        'description',
        'cid',
        'lid',
        'no_time_served',
        'no_time_corrected',
        'no_time_incorrected',
        'no_time_unattempted',
    ];

    public function setAttribute($key, $value)
    {
        if (in_array($key, ['question_type', 'question', 'description']) && $value) {
            $value = ucwords($value);
        }

        return parent::setAttribute($key, $value);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'cid', 'cid');
    }

    public function options()
    {
        return $this->hasMany(Option::class, 'qid', 'qid');
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($question) {
            $question->options()->delete();
        });
    }

    public static function getExamQuestions($qids)
    {
        if (empty($qids)) {
            $qids = [0];
        } elseif (is_string($qids)) {
            $qids = explode(',', $qids);
        }

        return static::with('subject')
            ->whereIn('qid', $qids)
            ->orderByRaw("FIELD(qid, " . implode(',', $qids) . ")")
            ->get()
            ->toArray();
    }
}
