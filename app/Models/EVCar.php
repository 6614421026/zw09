<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EVCar extends Model
{
    protected $table = "evcar";
    protected $fillable = [
        'evc_model',
        'evc_year',
        'evc_price',
        'evc_battery',
        'evc_brd_id'
    ];
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'evc_brd_id');
    }
}
