<?php

namespace App\Models;

use App\Models\Support\School;
use App\Models\Support\Classes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'uid';
    public $timestamps = false;

    protected $guarded = ['*'];

    protected $hidden = [
        'password',
    ];

    public function classes()
    {
        return $this->belongsTo(Classes::class, 'dept', 'deptID');
    }

    public function username()
    {
        return 'registration_no';
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'school_id', 'sid');
    }
}
