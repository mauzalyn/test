<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('hasil_analisis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('wilayah_id')->constrained('wilayah')->cascadeOnDelete();
            $t->foreignId('kategori_id')->constrained('kategori_kerawanan')->cascadeOnDelete();
            $t->decimal('total_skor', 5, 2);
            $t->unique('wilayah_id');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('hasil_analisis'); }
};
