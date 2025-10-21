<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'version',
        'cidr',
        'routed_via_asset_id',
        'note',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function routedViaAsset()
    {
        return $this->belongsTo(Asset::class, 'routed_via_asset_id');
    }
}
