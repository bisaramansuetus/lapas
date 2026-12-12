<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contributor extends Model
{
    protected $fillable = [
        'name', 'role', 'city', 'bio', 'quote', 'avatar_url', 'status'
    ];
}
