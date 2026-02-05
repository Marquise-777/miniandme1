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
        Schema::create('item_variant_combinations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_variant_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('size_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('color_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('sku')->unique();
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Prevent duplicate combinations
            $table->unique(
                ['item_variant_id', 'size_id', 'color_id'],
                'variant_size_color_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_variant_combinations');
    }
};
