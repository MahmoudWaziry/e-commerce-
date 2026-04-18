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
            $table->string('name',200);
            $table->text('desc',255);
            $table->decimal('price',8,2);
            $table->integer('quantity');
            $table->string('image',255)->nullable();
            $table->enum('status',['latestProduct','featured','flashDeals','lastMinute'])->default('latestProduct');
            $table->foreignId('category_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
