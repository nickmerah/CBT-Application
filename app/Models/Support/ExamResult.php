<?php

namespace App\Models\Support;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamResult extends Model
{
    use HasFactory;

    protected $table = 'result';
    protected $primaryKey = 'rid';
    public $timestamps = false;

    protected $fillable = [
        'quid',
        'uid',
        'result_status',
        'start_time',
        'end_time',
        'categories',
        'category_range',
        'r_qids',
        'individual_time',
        'total_time',
        'score_obtained',
        'percentage_obtained',
        'attempted_ip',
        'score_individual',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'uid', 'uid');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'quid', 'quid');
    }

    public function getEndTimeAttribute($value)
    {
        return Carbon::createFromTimestamp($value)->setTimezone('Africa/Lagos')->format('d-M-Y H:i:s');
    }
}
