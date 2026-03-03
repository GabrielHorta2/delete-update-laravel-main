<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;



return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // Nome do produto (string)
            $table->text('description')->nullable(); // Descrição (text) - opcional
            $table->integer('stock_quantity');  // Quantidade em estoque (integer)
            $table->decimal('unit_price', 8, 2); // Preço unitário (decimal, 8 dígitos no total, 2 após a vírgula)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }

};
