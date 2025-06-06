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
            $table->string('Winery');
            $table->string('Grape');
            $table->decimal('Price', 8, 2);
            $table->string('Shop');
            $table->string('Qualification');
            $table->enum('Kind', ['Red', 'White', 'Rose']);
            $table->enum('Type', ['Standard', 'Dessert', 'Port', 'Sparkling']);
            $table->string('Size');
            $table->date('ShelfLifeStart');
            $table->date('ShelfLifeEnd');
            $table->string('Region');
            $table->string('Country');
            $table->enum('Storage', ['Standard', 'Preserve', 'Archive']);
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
