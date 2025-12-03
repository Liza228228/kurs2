<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('stocks_ingredients', function (Blueprint $table) {
            $table->id(); // ID записи о запасе ингредиента на складе
            $table->decimal('quantity', 10, 3); // Количество ингредиента на складе
            $table->date('expiration_date')->nullable(); // Срок годности ингредиента
            $table->foreignId('idWarehouse')->constrained('warehouses')->onDelete('cascade'); // ID склада
            $table->foreignId('idIngredient')->constrained('ingredients')->onDelete('cascade'); // ID ингредиента
            $table->timestamps(); // created_at и updated_at

            $table->unique(['idWarehouse', 'idIngredient']); // Уникальная комбинация склада и ингредиента
        });
    } 

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('stocks_ingredients');
    }
};