<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipment';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'category_id',
        'name',
        'description',
        'image_url',
        'total_stock',
        'daily_rate',
        'deposit',
        'replacement_price',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'total_stock' => 'integer',
        'daily_rate' => 'integer',
        'deposit' => 'integer',
        'replacement_price' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function packageItems()
    {
        return $this->hasMany(PackageItem::class);
    }
}
