<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Passenger extends Model
{
    protected $fillable = ['reservation_id', 'first_name', 'last_name', 'email'];

    public function reservation() {
        return $this->belongsTo(Reservation::class);
    }
    
}
