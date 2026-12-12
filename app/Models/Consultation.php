<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    // TAMBAHKAN KODE DI BAWAH INI
    protected $fillable = [
        'name',
        'email',
        'whatsapp',
        'topic',
        'description',
        'consent_privacy',
        'status',
        'admin_notes'
    ];
}
