<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetRequest extends Model
{
    protected $fillable = ['user_id', 'asset_id', 'quantity', 'status', 'reason', 'admin_note'];

    // Relasi ke User (Siapa yang meminjam)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Asset (Barang apa yang dipinjam) - INI YANG TADI KURANG
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}