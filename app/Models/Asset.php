<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category_id',
        'location_id',
        'supplier_id',
        'condition_status',
        'purchase_date',
        'price',
        'image',
    ];

    /**
     * Get the category that owns the asset.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the location that owns the asset.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get the supplier that owns the asset.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the asset mutations for the asset.
     */
    public function assetMutations(): HasMany
    {
        return $this->hasMany(AssetMutation::class);
    }

    /**
     * Get the asset loans for the asset.
     */
    public function assetLoans(): HasMany
    {
        return $this->hasMany(AssetLoan::class);
    }
}

