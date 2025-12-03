<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_product',
        'description',
        'weight',
        'price',
        'available',
        'quantity',
        'expiration_date',
        'idIngredient',
        'idCategory',
    ];

    protected $casts = [
        'available' => 'boolean',
        'weight' => 'decimal:2',
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'expiration_date' => 'date',
    ];

    /**
     * Boot метод для автоматического изменения доступности
     */
    protected static function boot()
    {
        parent::boot();

        // Автоматически делаем продукт недоступным, если количество стало 0
        static::saving(function ($product) {
            if ($product->quantity == 0) {
                $product->available = false;
            }
        });
    }

    /**
     * Получить категорию продукта
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'idCategory');
    }

    /**
     * Получить изображения продукта
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'idProduct');
    }

    /**
     * Получить основное изображение продукта
     */
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class, 'idProduct')->where('is_primary', 1);
    }

    /**
     * Получить рецепт продукта (ингредиенты)
     */
    public function recepts()
    {
        return $this->hasMany(Recept::class, 'idProduct');
    }

    /**
     * Получить ингредиенты продукта через рецепт
     */
    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'recepts', 'idProduct', 'idIngredient')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}
