<?php

namespace App\Models;

use Database\Factories\OilTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OilType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'display_order'];

    protected static function newFactory()
    {
        return OilTypeFactory::new();
    }

    public function prices(): HasMany
    {
        return $this->hasMany(PriceLog::class, 'type_id');
    }
}
