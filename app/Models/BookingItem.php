<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingItem extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'booking_id',
        'equipment_id',
        'qty',
        'unit_price',
        'condition',
        'fine_amount',
        'note',
    ];

    protected $casts = [
        'qty' => 'integer',
        'unit_price' => 'integer',
        'fine_amount' => 'integer',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
