<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pertanyaan tambahan untuk peserta (opsional). Nama/email/HP sudah diambil dari akun pembeli.
return new class extends Migration {
    public function up(): void {
        Schema::create('event_questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->string('label');
            $t->enum('type', ['text', 'select'])->default('text');
            $t->string('options')->nullable(); // untuk type select: "S,M,L,XL"
            $t->boolean('is_required')->default(false);
        });
    }
    public function down(): void { Schema::dropIfExists('event_questions'); }
};
