<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Get the assets for the location.
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    /**
     * Get the asset mutations from this location.
     */
    public function assetMutationsFrom(): HasMany
    {
        return $this->hasMany(AssetMutation::class, 'from_location_id');
    }

    /**
     * Get the asset mutations to this location.
     */
    public function assetMutationsTo(): HasMany
    {
        return $this->hasMany(AssetMutation::class, 'to_location_id');
    }
}

