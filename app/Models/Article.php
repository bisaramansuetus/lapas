<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'section', 'category', 'author_name', 
        'image_url', 'summary', 'content', 'status', 'published_at', 
        'featured', 'medium', 'dimensions'
    ];
}
