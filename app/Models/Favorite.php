<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school_id',
    ];


    /**
     * User pemilik favorit
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }


    /**
     * Sekolah yang difavoritkan
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(
            School::class
        );
    }
}
