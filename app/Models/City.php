<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $guarded = [];

    /**
     * İl → İlçeler
     */
    public function districts()
    {
        return $this->hasMany(District::class);
    }
	public function neighborhoods()
{
    return $this->hasMany(Neighborhood::class);
}

    protected static function boot()
    {
        parent::boot();
        
        // Cache'i temizle
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('cities_all');
        });
        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('cities_all');
        });
    }
}