<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AffiliateLink extends Model
{
    use HasFactory;
    protected $fillable = [
        'program_name',
        'category',
        'title',
        'url',
        'tracking_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function clicks(): HasMany
    {
        return $this->hasMany(AffiliateClickLog::class);
    }
}
