<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class School extends Model
{
    use HasFactory;

    protected $table = 'school';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'sid',
        'name',
        'domain',
        'subdomain',
    ];
}
