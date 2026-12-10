<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Silo extends Model
{
    protected $fillable = ['name', 'capacity'];

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }
}