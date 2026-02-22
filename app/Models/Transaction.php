<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model {
    protected $fillable = ['asset_id', 'type', 'quantity', 'transaction_date', 'recipient_or_sender'];

    public function asset(): BelongsTo {
        return $this->belongsTo(Asset::class);
    }

    protected static function booted() {
        static::created(function ($transaction) {
            $asset = Asset::find($transaction->asset_id);
            if ($transaction->type === 'in') {
                $asset->increment('stock', $transaction->quantity);
            } else {
                $asset->decrement('stock', $transaction->quantity);
            }
        });
    }
}