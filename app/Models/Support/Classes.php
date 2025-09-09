<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Classes extends Model
{
    use HasFactory;

    protected $table = 'dept';
    protected $primaryKey = 'deptID';
    public $timestamps = false;

    protected $fillable = [
        'deptName',
        'portal_dept_id',
        'portal_class_id',
    ];

    protected function deptName(): Attribute
    {
        return Attribute::make(
            get: fn($value) => strtoupper($value),
            set: fn($value) => strtoupper($value),
        );
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($class) {
            $class->school_id = auth('admin')->user()->school_id ?? 0;
        });
    }
}
