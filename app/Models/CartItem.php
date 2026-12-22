<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['cart_id', 'tour_id', 'adults_count', 'children_count', 'selected_date'];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}