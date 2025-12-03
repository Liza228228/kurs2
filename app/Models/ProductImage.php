<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'path',
        'is_primary',
        'idProduct',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    /**
     * Получить продукт
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'idProduct');
    }
}










