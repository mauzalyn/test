<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kawasan_rawan_banjir', function (Blueprint $t) {
            $t->id();
            $t->foreignId('wilayah_id')->constrained('wilayah')->cascadeOnDelete();
            $t->foreignId('kategori_id')->constrained('kategori_kerawanan')->cascadeOnDelete();
            $t->string('nama');
            $t->longText('geojson')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('kawasan_rawan_banjir'); }
};
