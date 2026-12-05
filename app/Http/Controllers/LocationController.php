<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\District;
use App\Models\Village;

class LocationController extends Controller
{
    public function cities()
    {
        return response()->json(
            City::orderBy('name')->get()
        );
    }


    public function districts(City $city)
    {
        return response()->json(
            District::where(
                'city_id',
                $city->id
            )
            ->orderBy('name')
            ->get()
        );
    }


    public function villages(District $district)
    {
        return response()->json(
            Village::where(
                'district_id',
                $district->id
            )
            ->orderBy('name')
            ->get()
        );
    }
}