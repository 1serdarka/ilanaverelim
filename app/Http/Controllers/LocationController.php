<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\District;
use App\Models\Neighborhood;

class LocationController extends Controller
{
    // Şehre göre ilçeleri getir
    public function getDistricts($city_id)
    {
        $districts = District::where('city_id', $city_id)->orderBy('name', 'asc')->get();
        return response()->json($districts);
    }

    // İlçeye göre mahalleleri getir
    public function getNeighborhoods($district_id)
    {
        $neighborhoods = Neighborhood::where('district_id', $district_id)->orderBy('name', 'asc')->get();
        return response()->json($neighborhoods);
    }
}