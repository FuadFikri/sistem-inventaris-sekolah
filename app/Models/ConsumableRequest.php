<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsumableRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'consumable_id',
        'amount',
        'status',
        'request_date',
        'rejection_reason',
    ];

    /**
     * Get the user that owns the request.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the consumable that owns the request.
     */
    public function consumable(): BelongsTo
    {
        return $this->belongsTo(Consumable::class);
    }
}

