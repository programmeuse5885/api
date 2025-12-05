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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // nombre del material
            $table->string('type');               // cera, esencia, colorante, aceite, etc.
            $table->decimal('price', 8, 2);       // costo unitario
            $table->string('unit');               // gramos, ml, pieza
            $table->integer('stock');             // cantidad en inventario
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // relación con categorías
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
