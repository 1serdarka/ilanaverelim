<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $guarded = [];

    /**
     * İlçe → İl
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * İlçe → Mahalleler
     */
    public function neighborhoods()
    {
        return $this->hasMany(Neighborhood::class);
    }

    protected static function boot()
    {
        parent::boot();
        
        // Cache'i temizle
        static::saved(function ($district) {
            \Illuminate\Support\Facades\Cache::forget('districts_city_' . $district->city_id);
        });
        static::deleted(function ($district) {
            \Illuminate\Support\Facades\Cache::forget('districts_city_' . $district->city_id);
        });
    }
}
