<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockIngredient extends Model
{
    use HasFactory;

    protected $table = 'stocks_ingredients';

    protected $fillable = [
        'quantity',
        'expiration_date',
        'idWarehouse',
        'idIngredient',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'expiration_date' => 'date',
    ];

    /**
     * Получить склад
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'idWarehouse');
    }

    /**
     * Получить ингредиент
     */
    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class, 'idIngredient');
    }
}

