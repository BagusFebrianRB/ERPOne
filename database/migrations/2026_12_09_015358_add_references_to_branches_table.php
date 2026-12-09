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
        Schema::table('branches', function (Blueprint $table) {
            $table->foreignId('province_id')->nullable()->after('address')->constrained();
            $table->foreignId('city_id')->nullable()->after('province_id')->constrained();
            $table->boolean('is_office')->default(true)->after('email');
            $table->boolean('is_warehouse')->default(false)->after('is_office');
            $table->boolean('is_store')->default(false)->after('is_warehouse');
            $table->dropColumn('city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->string('city', 100)->nullable();
            $table->dropColumn(['is_office', 'is_warehouse', 'is_store']);
            $table->dropConstrainedForeignId('city_id');
            $table->dropConstrainedForeignId('province_id');
        });
    }
};
