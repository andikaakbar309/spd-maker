<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpdPengajuanItem extends Model
{
    protected $fillable = [
        'spd_id',
        'kode_item',
        'amount',
    ];

    public function spd(): BelongsTo
    {
        return $this->belongsTo(Spd::class);
    }
}
