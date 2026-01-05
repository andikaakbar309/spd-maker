<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Spd extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'jabatan',
        'tanggal_text',
        'tujuan',
        'created_by',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function Items(): HasMany
    {
        return $this->hasMany(SpdPengajuanItem::class);
    }

    public function AmountByKode(string $kode): int
    {
        return (int) $this->Items()->firstWhere('kode_item', $kode)->amount ?? 0;
    }
}
