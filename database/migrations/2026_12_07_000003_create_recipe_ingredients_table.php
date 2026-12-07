<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity', 8, 2);                 // takaran untuk dibaca
            $table->string('unit', 30);                         // satuan takaran
            $table->unsignedSmallInteger('buy_quantity')->default(1); // jumlah satuan jual yang dibeli
            $table->string('note', 150)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->unique(['recipe_id', 'ingredient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_ingredients');
    }
};
