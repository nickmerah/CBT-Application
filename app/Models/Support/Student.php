<?php

namespace App\Models\Support;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $table = 'users';
    protected $primaryKey = 'uid';
    public $timestamps = false;

    protected $fillable = [
        'password',
        'registration_no',
        'first_name',
        'last_name',
        'other_name',
        'dept',
        'user_status',
        'school_id',
        'portal_dept_id',
        'portal_class_id',
    ];

    protected $hidden = [
        'password',
    ];

    public function getPasswordAttribute()
    {
        return null;
    }

    public function setAttribute($key, $value)
    {
        if (in_array($key, ['first_name', 'last_name', 'other_name', 'registration_no']) && $value) {
            $value = strtoupper($value);
        }

        return parent::setAttribute($key, $value);
    }


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($student) {
            $student->school_id = auth('admin')->user()->school_id ?? 0;

            if (empty($student->password) && !empty($student->registration_no)) {
                $student->password = Hash::make($student->registration_no);
            }
        });

        static::updating(function ($student) {
            if ($student->isDirty('password') && !empty($student->password)) {
                $student->password = Hash::make($student->password);
            }
        });
    }

    public function className()
    {
        return $this->belongsTo(Classes::class, 'dept', 'deptID');
    }
}
