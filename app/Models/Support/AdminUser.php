<?php

namespace App\Models\Support;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AdminUser extends Authenticatable
{
    use Notifiable;

    protected $table = 'admin_users';
    protected $primaryKey = 'uid';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'user_status',
        'password',
        'school_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'school_id', 'sid');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            $user->school_id = auth('admin')->user()->school_id ?? 0;
        });
    }
}
