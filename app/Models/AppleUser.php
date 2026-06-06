<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppleUser extends Model
{
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'chances',
        'company'
    ];
}
