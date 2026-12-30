<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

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
