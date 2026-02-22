<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model 
{
    protected $fillable = ['name'];

    /**
     * Relasi ke model Asset agar bisa dihitung jumlahnya (withCount)
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
}