<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProviderAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'account_name',
        'note',
    ];

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}
