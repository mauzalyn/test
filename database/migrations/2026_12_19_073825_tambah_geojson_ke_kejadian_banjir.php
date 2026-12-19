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
        Schema::table('kejadian_banjir', function (Blueprint $table) {
            // longText: kumpulan beberapa area bisa melebihi batas 64 KB tipe text
            $table->longText('geojson')->nullable()->after('longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kejadian_banjir', function (Blueprint $table) {
            $table->dropColumn('geojson');
        });
    }
};