<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // DROP OLD RELATION
            $table->dropForeign(['item_variant_id']);
            $table->dropColumn(['item_variant_id', 'rate', 'total']);

            // ADD NEW RELATION
            $table->foreignId('item_variant_combination_id')
                ->after('order_id')
                ->constrained('item_variant_combinations')
                ->restrictOnDelete();

            // SNAPSHOT FIELDS
            $table->string('sku')->after('item_variant_combination_id');
            $table->decimal('price', 10, 2)->after('sku');

            // CALCULATED
            $table->decimal('subtotal', 10, 2)->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['item_variant_combination_id']);
            $table->dropColumn(['item_variant_combination_id', 'sku', 'price', 'subtotal']);

            $table->foreignId('item_variant_id')
                ->constrained('item_variants')
                ->restrictOnDelete();

            $table->decimal('rate', 10, 2);
            $table->decimal('total', 10, 2);
        });
    }
};
