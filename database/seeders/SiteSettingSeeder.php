<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::create([
            'site_name' => 'LapAs',
            'tagline' => 'Lepaskan Amarahmu Panggil Allah Selalu',
            'hero_headline' => 'Temukan Makna, Lepaskan Amarah, dan Kembali pada Nilai Kehidupan.',
            'hero_subheadline' => 'LapAs adalah ruang literasi, refleksi, dan ekspresi untuk berbagi pemikiran, karya, serta inspirasi bagi kehidupan yang lebih bermakna.',
            // Kolom lain boleh dibiarkan kosong dulu untuk saat ini
        ]);
    }
}
