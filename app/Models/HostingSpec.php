<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostingSpec extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'disk_mb',
        'bandwidth_gb',
        'panel',
        'domains',
    ];

    protected $casts = [
        'domains' => 'array',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
