<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'version',
        'address',
        'gateway',
        'netmask',
        'cidr',
        'is_primary',
        'purpose',
        'notes',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
