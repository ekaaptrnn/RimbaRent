<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'description',
        'image_url',
        'daily_rate',
        'deposit',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'daily_rate' => 'integer',
        'deposit' => 'integer',
    ];

    public function items()
    {
        return $this->hasMany(PackageItem::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
