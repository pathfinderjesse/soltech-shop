<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Enable mass assignment
    protected $fillable = [
        'title',
        'slug',
        'author',
        'isbn',
        'price',
        'stock',
        'published_year',
        'description',
        'cover_image',
        'category_id',
        'publisher_id',
    ];
}
