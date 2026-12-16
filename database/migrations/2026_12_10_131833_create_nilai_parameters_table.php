<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('nilai_parameter', function (Blueprint $t) {
            $t->id();
            $t->foreignId('wilayah_id')->constrained('wilayah')->cascadeOnDelete();
            $t->foreignId('parameter_id')->constrained('parameter_kerawanan')->cascadeOnDelete();
            $t->unsignedTinyInteger('skor');
            $t->unique(['wilayah_id', 'parameter_id']);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('nilai_parameter'); }
};
