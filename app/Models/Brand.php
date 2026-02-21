<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $table = "brand";
    protected $fillable = ["brd_name"];

    public function evcars()  
    {
        return $this->hasMany(EVCar::class, 'evc_brd_id');
    }
}

