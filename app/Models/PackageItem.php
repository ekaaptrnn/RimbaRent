<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageItem extends Model
{
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'package_id',
        'equipment_id',
        'qty',
    ];

    protected $casts = [
        'qty' => 'integer',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
