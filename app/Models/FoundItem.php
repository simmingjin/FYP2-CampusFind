<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class FoundItem extends Model
{
    protected $fillable = [
    'user_id',
    'item_name',
    'category',
    'description',
    'location',
    'storage_location',
    'found_date',
    'image',
    'status',
];

public function user()
{
    return $this->belongsTo(User::class);
}
    //
}
