<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenance extends Model
{
    protected $table = 'equipment_maintenances';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'equipment_id', 'quantity', 'reason', 'photo_path', 'status',
        'resolution_note', 'reported_by_id', 'resolved_by_id', 'resolved_at',
    ];

    protected $casts = ['quantity' => 'integer', 'resolved_at' => 'datetime'];

    public function equipment() { return $this->belongsTo(Equipment::class); }
    public function reporter() { return $this->belongsTo(User::class, 'reported_by_id'); }
    public function resolver() { return $this->belongsTo(User::class, 'resolved_by_id'); }
}