<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kategori_kerawanan', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('warna');
            $t->decimal('skor_min', 5, 2);
            $t->decimal('skor_max', 5, 2);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('kategori_kerawanan'); }
};
