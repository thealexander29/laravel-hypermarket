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
        Schema::table('carts', function (Blueprint $table) {
            $table->unsignedBigInteger('article')->nullable()->after('order_id');
            $table->string('title')->nullable()->after('article');
            $table->decimal('price')->nullable()->after('title');
            $table->decimal('old_price')->nullable()->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('article');
            $table->dropColumn('title');
            $table->dropColumn('price');
            $table->dropColumn('old_price');
        });
    }
};
