<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LostItem extends Model
{
    protected $fillable = [
        'user_id',
        'item_name',
        'category',
        'description',
        'location',
        'lost_date',
        'image',
    ];

    /**
     * Get the user who reported this lost item.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

