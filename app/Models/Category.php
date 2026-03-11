<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model 
{
    // Tambahkan can_be_loaned di sini
    protected $fillable = ['name', 'can_be_loaned']; 

    // Tambahkan cast agar 0/1 dari database jadi silang/centang di tampilan
    protected $casts = [
        'can_be_loaned' => 'boolean',
    ];

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
}