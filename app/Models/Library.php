<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Library extends Model
{
    protected $fillable = [
        'name',
        'address',
        'city',
        'district',
        'village',
        'latitude',
        'longitude',
        'google_maps_url',
        'phone',
        'website',
        'opening_hours',
        'photo',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(LibraryFavorite::class);
    }
}