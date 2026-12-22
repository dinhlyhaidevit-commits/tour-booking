<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    protected $fillable = [
        'booking_id', 'tour_id', 'departure_date', 'adults_count',
        'children_count', 'unit_price_adult', 'unit_price_child', 'total_item_price'
    ];

    public function booking() { return $this->belongsTo(Booking::class); }
    public function tour() { return $this->belongsTo(Tour::class); }
}