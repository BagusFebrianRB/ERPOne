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
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('business_entity_id')->nullable()->after('id')->constrained();
            $table->foreignId('province_id')->nullable()->after('address')->constrained();
            $table->foreignId('city_id')->nullable()->after('province_id')->constrained();
            $table->dropColumn(['city', 'province']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('city', 100)->nullable();
            $table->string('province', 100)->nullable();
            $table->dropConstrainedForeignId('city_id');
            $table->dropConstrainedForeignId('province_id');
            $table->dropConstrainedForeignId('business_entity_id');
        });
    }
};
