<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    protected static function boot()
    {
        parent::boot();
        
        // Cache'i temizle
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('categories_all');
        });
        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('categories_all');
        });
    }
}
