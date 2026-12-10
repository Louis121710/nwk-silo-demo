<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $fillable = ['silo_id', 'farmer_name', 'tonnes', 'delivered_on'];

    protected $casts = [
        'delivered_on' => 'date',
    ];

    public function silo(): BelongsTo
    {
        return $this->belongsTo(Silo::class);
    }
}