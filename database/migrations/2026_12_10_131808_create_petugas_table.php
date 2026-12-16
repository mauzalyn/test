<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('petugas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('wilayah_id')->constrained('wilayah')->cascadeOnDelete();
            $t->string('nama');
            $t->string('telepon');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('petugas'); }
};
