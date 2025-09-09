<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subject extends Model
{
    use HasFactory;

    protected $table = 'category';
    protected $primaryKey = 'cid';
    public $timestamps = false;

    protected $fillable = [
        'category_name',
    ];

    protected function categoryName(): Attribute
    {
        return Attribute::make(
            get: fn($value) => strtoupper($value),
            set: fn($value) => strtoupper($value),
        );
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($subject) {
            $subject->school_id = auth('admin')->user()->school_id ?? 0;
        });
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'cid', 'cid');
    }

    protected static function booted()
    {
        static::deleting(function ($subject) {
            $subject->questions()->delete();
        });
    }

    public function exams()
    {
        return $this->belongsToMany(Exam::class, 'exam_subject', 'subject_id', 'exam_id')
            ->withPivot('no_of_questions', 'qids');
    }
}
