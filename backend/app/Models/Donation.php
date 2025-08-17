<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','campaign_id','amount','currency','status','payment_gateway','payment_reference','meta',
        'method','is_recurring','is_anonymous','note'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'meta' => 'array',
        'is_recurring' => 'boolean',
        'is_anonymous' => 'boolean',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function campaign(): BelongsTo { return $this->belongsTo(Campaign::class); }
}
