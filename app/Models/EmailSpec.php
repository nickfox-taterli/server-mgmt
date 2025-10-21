<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailSpec extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'mailbox_quota_mb',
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
