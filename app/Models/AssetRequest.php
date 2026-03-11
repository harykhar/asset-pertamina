<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetRequest extends Model
{
    protected $fillable = ['user_id', 'asset_id', 'quantity', 'status', 'reason', 'admin_note'];

    /**
     * Relasi ke User (Siapa yang meminjam)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Asset (Barang apa yang dipinjam)
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * Logika otomatis untuk update stok barang berdasarkan status peminjaman
     */
    protected static function booted()
    {
        static::updated(function ($assetRequest) {
            // 1. Logika Kurangi Stok saat status berubah menjadi 'approved' (Dipinjam)
            if ($assetRequest->isDirty('status') && $assetRequest->status === 'approved') {
                $asset = $assetRequest->asset;
                if ($asset) {
                    $asset->decrement('stock', $assetRequest->quantity);
                }
            }

            // 2. Logika Tambah Stok saat status berubah menjadi 'returned' (Kembali)
            if ($assetRequest->isDirty('status') && $assetRequest->status === 'returned') {
                $asset = $assetRequest->asset;
                if ($asset) {
                    $asset->increment('stock', $assetRequest->quantity);
                }
            }
        });
    }
}