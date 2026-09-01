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
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_product_parent_id_index');
            $table->dropForeign(['product_parent_id']);
            $table->dropColumn('product_parent_id');
            $table->foreignId('product_group_id')->after('category_id')->index()->constrained('product_groups');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_product_group_id_index');
            $table->dropForeign(['product_group_id']);
            $table->dropColumn('product_group_id');
            $table->foreignId('product_parent_id')->after('category_id')->index()->constrained('product_parents');
        });
    }
};
