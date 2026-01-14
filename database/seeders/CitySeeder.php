<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. ADIYAMAN ve İlçeleri (Öncelik Bizim)
        $adiyaman = \App\Models\City::create(['name' => 'Adıyaman', 'slug' => 'adiyaman', 'plate_no' => 2]);
        $adiyaman->districts()->createMany([
            ['name' => 'Merkez', 'slug' => 'adiyaman-merkez'],
            ['name' => 'Kahta', 'slug' => 'kahta'],
            ['name' => 'Besni', 'slug' => 'besni'],
            ['name' => 'Gölbaşı', 'slug' => 'golbasi'],
        ]);

        // 2. İSTANBUL
        $istanbul = \App\Models\City::create(['name' => 'İstanbul', 'slug' => 'istanbul', 'plate_no' => 34]);
        $istanbul->districts()->createMany([
            ['name' => 'Kadıköy', 'slug' => 'kadikoy'],
            ['name' => 'Beşiktaş', 'slug' => 'besiktas'],
            ['name' => 'Esenyurt', 'slug' => 'esenyurt'],
        ]);

        // 3. ANKARA
        $ankara = \App\Models\City::create(['name' => 'Ankara', 'slug' => 'ankara', 'plate_no' => 6]);
        $ankara->districts()->createMany([
            ['name' => 'Çankaya', 'slug' => 'cankaya'],
            ['name' => 'Mamak', 'slug' => 'mamak'],
        ]);
        
        // 4. KATEGORİLERİ DE ARADAN ÇIKARALIM (Hediye)
        \App\Models\Category::create(['name' => 'Emlak', 'slug' => 'emlak', 'icon' => 'heroicon-o-home']);
        \App\Models\Category::create(['name' => 'Vasıta', 'slug' => 'vasita', 'icon' => 'heroicon-o-truck']);
        \App\Models\Category::create(['name' => 'Yeme İçme', 'slug' => 'yeme-icme', 'icon' => 'heroicon-o-cake']);
    }
}
