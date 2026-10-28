<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'code',
        'user_id',
        'contact_name',
        'contact_email',
        'contact_phone',
        'start_date',
        'end_date',
        'days',
        'package_id',
        'package_qty',
        'subtotal',
        'deposit',
        'protection',
        'protection_fee',
        'total_price',
        'fine_total',
        'status',
        'payment_status',
        'paid_at',
        'expires_at',
        'picked_up_at',
        'returned_at',
        'handover_note',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'days' => 'integer',
        'package_qty' => 'integer',
        'subtotal' => 'integer',
        'deposit' => 'integer',
        'protection' => 'boolean',
        'protection_fee' => 'integer',
        'total_price' => 'integer',
        'fine_total' => 'integer',
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function cancelRequests()
    {
        return $this->hasMany(CancelRequest::class);
    }

    public function latestCancelRequest()
    {
        return $this->hasOne(CancelRequest::class)->latestOfMany();
    }
}
