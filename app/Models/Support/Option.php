<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Option extends Model
{
    use HasFactory;

    protected $table = 'options';
    protected $primaryKey = 'oid';
    public $timestamps = false;

    protected $fillable = [
        'qid',
        'q_option',
        'score',
    ];

    public function setAttribute($key, $value)
    {
        if (in_array($key, ['question_type', 'question', 'description']) && $value) {
            $value = ucwords($value);
        }

        return parent::setAttribute($key, $value);
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'qid', 'qid');
    }

    public static function getExamOptions($qids)
    {
        if (empty($qids)) {
            $qids = [0];
        } elseif (is_string($qids)) {
            $qids = explode(',', $qids);
        }

        $qids = array_map('intval', $qids);

        return static::whereIn('qid', $qids)
            ->orderByRaw("FIELD(qid, " . implode(',', $qids) . ")")
            ->get()
            ->toArray();
    }
}
