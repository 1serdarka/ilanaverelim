<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\City;
use App\Models\District;
use App\Models\Neighborhood;

class ListingController extends Controller
{
    public function show($city, $district, $neighborhood, $listing)
    {
        $cityModel = City::where('slug', $city)->firstOrFail();
        $districtModel = District::where('slug', $district)
            ->where('city_id', $cityModel->id)
            ->firstOrFail();

        $neighborhoodModel = Neighborhood::where('slug', $neighborhood)
            ->where('district_id', $districtModel->id)
            ->firstOrFail();

        $listingModel = Listing::where('slug', $listing)
            ->where('neighborhood_id', $neighborhoodModel->id)
            ->where('status', true)
            ->firstOrFail();

        return view('listing.show', compact(
            'listingModel',
            'cityModel',
            'districtModel',
            'neighborhoodModel'
        ));
    }
}
