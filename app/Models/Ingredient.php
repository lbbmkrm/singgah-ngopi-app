<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'unit', 'stock', 'min_stock'];

    protected $casts = [
        'stock'     => 'decimal:2',
        'min_stock' => 'decimal:2',
    ];

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }
}
