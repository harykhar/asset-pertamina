<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model {
    protected $fillable = ['category_id', 'item_code', 'item_name', 'unit', 'stock'];

    public function category(): BelongsTo {
        return $this->belongsTo(Category::class);
    }
}