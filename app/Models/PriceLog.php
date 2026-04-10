<?php

namespace App\Models;

use Database\Factories\PriceLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'type_id',
        'price',
        'price_change',
        'status',
        'effective_date',
        'is_tomorrow',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'price_change' => 'decimal:2',
        'effective_date' => 'date',
        'is_tomorrow' => 'boolean',
    ];

    protected static function newFactory()
    {
        return PriceLogFactory::new();
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(OilProvider::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(OilType::class);
    }
}
