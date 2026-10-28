<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'actor_id',
        'action',
        'entity',
        'entity_id',
        'detail',
    ];

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
