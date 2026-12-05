<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    use HasFactory;


protected $fillable = [
    'name',
    'level',
    'status',
    'city_id',
    'district_id',
    'village_id',
    'photo',
    'address',
    'google_maps',
    'website',
    'description',
    'accreditation',
    'latitude',
    'longitude',
];


    /*
    |--------------------------------------------------------------------------
    | City
    |--------------------------------------------------------------------------
    */

    public function city()
    {
        return $this->belongsTo(
            City::class
        );
    }


    /*
    |--------------------------------------------------------------------------
    | District
    |--------------------------------------------------------------------------
    */

    public function district()
    {
        return $this->belongsTo(
            District::class
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Village
    |--------------------------------------------------------------------------
    */

    public function village()
    {
        return $this->belongsTo(
            Village::class
        );
    }

    public function favorites(): HasMany
{
    return $this->hasMany(Favorite::class);
}
}