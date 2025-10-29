<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class UserNew extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'user_new'; // use your custom table

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        // 'remember_token',
    ];
}
