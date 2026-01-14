<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\City;
use App\Models\District;
use App\Models\Neighborhood;

class TurkeyLocationSeeder extends Seeder
{
    public function run(): void
    {
        $basePath = database_path('data/turkiye');

        /*
        |--------------------------------------------------------------------------
        | 1️⃣ ŞEHİRLER
        |--------------------------------------------------------------------------
        */
        $cities = json_decode(File::get($basePath . '/sehirler.json'), true);

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['id' => (int) $city['sehir_id']],
                [
                    'plate_no' => (int) $city['sehir_id'],
                    'name'     => $city['sehir_adi'],
                    'slug'     => Str::slug($city['sehir_adi']),
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 2️⃣ İLÇELER
        |--------------------------------------------------------------------------
        */
        $districts = json_decode(File::get($basePath . '/ilceler.json'), true);

        foreach ($districts as $district) {
            District::updateOrCreate(
                ['id' => (int) $district['ilce_id']],
                [
                    'city_id' => (int) $district['sehir_id'],
                    'name'    => $district['ilce_adi'],
                    'slug'    => Str::slug($district['ilce_adi']),
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 3️⃣ MAHALLELER
        |--------------------------------------------------------------------------
        | ❗ city_id YOK — sadece district_id
        */
        $files = [
            'mahalleler-1.json',
            'mahalleler-2.json',
            'mahalleler-3.json',
            'mahalleler-4.json',
        ];

        foreach ($files as $file) {
            $neighborhoods = json_decode(
                File::get($basePath . '/' . $file),
                true
            );

            foreach ($neighborhoods as $n) {
                Neighborhood::updateOrCreate(
                    ['id' => (int) $n['mahalle_id']],
                    [
                        'district_id' => (int) $n['ilce_id'],
                        'name'        => $n['mahalle_adi'],
                        'slug'        => Str::slug($n['mahalle_adi']),
                    ]
                );
            }
        }
    }
}
