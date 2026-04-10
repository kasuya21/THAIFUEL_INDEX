<?php

namespace App\Models;

use Database\Factories\OilProviderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OilProvider extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'logo_url', 'website_url'];

    protected static function newFactory()
    {
        return OilProviderFactory::new();
    }

    public function prices(): HasMany
    {
        return $this->hasMany(PriceLog::class, 'provider_id');
    }
}
