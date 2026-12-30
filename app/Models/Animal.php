<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'species', 'breed', 'gender', 'age', 'age_unit',
        'weight', 'color', 'origin', 'description', 'traits',
        'special_needs', 'vaccinated', 'sterilized', 'health_notes',
        'status', 'location', 'shelter_name', 'photo',
    ];

    protected $casts = [
        'traits'     => 'array',
        'sterilized' => 'boolean',
        'age'        => 'integer',
        'weight'     => 'float',
    ];

    public function adoptions(): HasMany
    {
        return $this->hasMany(Adoption::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }
}