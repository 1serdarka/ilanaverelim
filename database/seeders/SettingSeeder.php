<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        // Önce temizle
        DB::table('settings')->truncate();

        // Senin migration yapına tam uygun veri:
        DB::table('settings')->insert([
            'site_name'  => 'ilanaverelim.com',
            'about_text' => "Türkiye'nin En İyi Firma Rehberi", // site_title yerine about_text kullandık
            'phone'      => '0850 123 45 67', // contact_phone yerine phone
            'email'      => 'info@ilanaverelim.com', // contact_email yerine email
            'address'    => 'Adıyaman, Merkez',
            'instagram'  => 'ilanaverelim',
            'facebook'   => 'ilanaverelim',
            'youtube'    => 'ilanaverelimtv',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}