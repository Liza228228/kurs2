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
        Schema::create('units', function (Blueprint $table) {
            $table->id(); // ID единицы измерения
            $table->string('name', 45); // Название единицы измерения
            $table->string('code', 45)->unique(); // Код единицы измерения
            $table->timestamps(); // created_at и updated_at

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('units');
    }
};












