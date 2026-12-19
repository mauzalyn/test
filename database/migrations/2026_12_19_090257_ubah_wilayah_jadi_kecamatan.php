<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wilayah', function (Blueprint $t) {
            $t->dropColumn(['nama', 'luas']);
        });

        Schema::table('wilayah', function (Blueprint $t) {
            $t->string('kota')->default('Pekanbaru')->after('kecamatan');
            $t->string('provinsi')->default('Riau')->after('kota');
        });
    }

    public function down(): void
    {
        Schema::table('wilayah', function (Blueprint $t) {
            $t->dropColumn(['kota', 'provinsi']);
        });

        Schema::table('wilayah', function (Blueprint $t) {
            $t->string('nama')->default('')->after('id');
            $t->decimal('luas', 12, 2)->default(0)->after('kecamatan');
        });
    }
};