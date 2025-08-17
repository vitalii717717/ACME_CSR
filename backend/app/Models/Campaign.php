<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_id','title','summary','description','category','department',
        'image_url','media','goal_amount','match_percentage','starts_at','ends_at','status'
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
        'goal_amount' => 'decimal:2',
        'match_percentage' => 'integer',
        'media' => 'array',
    ];

    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'owner_id'); }
    public function donations(): HasMany { return $this->hasMany(Donation::class); }
}
