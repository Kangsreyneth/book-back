<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // Fields that can be mass assigned
    protected $fillable = [
        'name',
    'telephone',
    'membership',
    'image',
    'joined_date',
    ];

     protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            if (empty($member->joined_date)) {
                $member->joined_date = now();
            }
        });
    }
}