<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    // Tambahkan kode di bawah ini
    protected $fillable = [
        'hero_image_url', 'site_name', 'tagline', 'hero_headline', 
        'hero_subheadline', 'about_profile', 'about_meaning', 
        'vision', 'mission', 'goals', 'founder_name', 'founder_role', 
        'founder_bio', 'contact_email', 'contact_whatsapp', 
        'contact_address', 'social_instagram', 'social_youtube', 
        'social_facebook', 'legal_disclaimer'
    ];
}
