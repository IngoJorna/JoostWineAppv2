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
        Schema::create('wines', function (Blueprint $table) {
            $table->id('WineId');
            $table->string('Name');
            $table->integer('Year');
            $table->integer('Quantity');
            $table->string('Winery')->nullable();
            $table->string('Grape')->nullable();
            $table->decimal('Price', 8, 2)->nullable();
            $table->string('Shop')->nullable();
            $table->string('Qualification')->nullable();
            $table->enum('Kind', ['Red', 'White', 'Rose']);
            $table->enum('Type', ['Standard', 'Dessert', 'Port', 'Sparkling'])->default('Standard');
            $table->string('Size')->nullable();
            $table->date('ShelfLifeStart')->nullable();
            $table->date('ShelfLifeEnd')->nullable();
            $table->string('Region')->nullable();
            $table->string('Country')->nullable();
            $table->enum('Storage', ['Standard', 'Preserve', 'Archive'])->default('Standard');
            $table->text('Comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wines');
    }
};
