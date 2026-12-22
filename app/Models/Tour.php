<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    protected $fillable = [
        'category_id',
        'tour_code',
        'title',
        'destination',
        'departure_location',
        'duration',
        'departure_date',
        'price_adult',
        'price_child',
        'available_slots',
        'image',
        'description',
        'itinerary',
        'is_active',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookingDetails()
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}