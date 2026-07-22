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
        Schema::table('product_user_carts', function (Blueprint $table) {
            Schema::rename('product_user_carts', 'carts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_user_carts', function (Blueprint $table) {
            Schema::rename('carts', 'product_user_carts');
        });
    }
};
