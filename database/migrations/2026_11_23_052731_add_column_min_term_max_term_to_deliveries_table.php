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
        Schema::table('deliveries', function (Blueprint $table) {
            $table->string('shipping_name')->after('shipping_uuid');
            $table->string('region')->after('shipping_name');
            $table->string('city')->after('region');
            $table->string('address')->after('city');
            $table->decimal('latitude')->nullable()->after('address');
            $table->decimal('longitude')->nullable()->after('latitude');
            $table->string('phone')->nullable()->after('longitude');
            $table->text('comment')->nullable()->after('phone');
            $table->renameColumn('term', 'min_term');
            $table->integer('max_term')->after('min_term');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropColumn('shipping_name');
            $table->dropColumn('region');
            $table->dropColumn('city');
            $table->dropColumn('address');
            $table->dropColumn('latitude');
            $table->dropColumn('longitude');
            $table->dropColumn('phone');
            $table->dropColumn('comment');
            $table->renameColumn('min_term', 'term');
            $table->dropColumn('max_term');
        });
    }
};
