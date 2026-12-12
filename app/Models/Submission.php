<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'submitter_name', 'submitter_email', 'city', 'type', 
        'title', 'category', 'content', 'image_url', 'bio', 
        'status', 'moderator_note'
    ];
}
