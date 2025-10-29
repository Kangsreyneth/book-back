<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Optional: if your table name is not plural, you can specify it
    protected $table = 'books';

    // Allow these columns to be mass assignable
    protected $fillable = [
        'image',
        'title',
        'author',
        'category',
        'isbn',
        'quantity',
        'description',
        'user_id',
    ];
}
