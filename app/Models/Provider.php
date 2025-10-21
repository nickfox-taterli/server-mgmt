<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'website',
    ];

    public function accounts()
    {
        return $this->hasMany(ProviderAccount::class);
    }

    public function regions()
    {
        return $this->hasMany(Region::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}
