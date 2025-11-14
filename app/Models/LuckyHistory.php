<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LuckyHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'lucky_link_id',
        'number',
        'win',
        'win_amount',
    ];

    public function luckyLink(): BelongsTo
    {
        return $this->belongsTo(LuckyLink::class);
    }
}
