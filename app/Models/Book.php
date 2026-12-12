<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'author_name', 'author_bio', 'cover_url', 
        'synopsis', 'launch_date', 'price', 'stock', 'status', 
        'order_link', 'is_demo', 'featured'
    ];
}
