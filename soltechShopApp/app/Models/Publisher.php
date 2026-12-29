<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publisher extends Model
{
    use HasFactory;

    // Enable Mass Assignment
    protected $fillable = ['name', 'slug', 'email', 'website', 'address'];
}
