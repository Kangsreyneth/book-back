<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'report'; // Add this line
    
    protected $fillable = [
        'report_month',
        'total_borrowed',
        'most_borrowed_book',
        'most_active_member',
        'late_returns',
        'new_members'
    ];
}
