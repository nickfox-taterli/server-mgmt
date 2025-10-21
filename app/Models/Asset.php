<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'name',
        'provider_id',
        'provider_account_id',
        'region_id',
        'purpose',
        'notes',
        'archived',
    ];

    protected $casts = [
        'archived' => 'boolean',
    ];

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function providerAccount()
    {
        return $this->belongsTo(ProviderAccount::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function serverSpec()
    {
        return $this->hasOne(ServerSpec::class);
    }

    public function hostingSpec()
    {
        return $this->hasOne(HostingSpec::class);
    }

    public function emailSpec()
    {
        return $this->hasOne(EmailSpec::class);
    }

    public function ipAddresses()
    {
        return $this->hasMany(IpAddress::class);
    }

    public function ipBlocks()
    {
        return $this->hasMany(IpBlock::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }
}
