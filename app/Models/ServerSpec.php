<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServerSpec extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'vcpu',
        'ram_mb',
        'disk_gb',
        'bandwidth_gb',
        'port_mbps',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
