<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Data pendaftaran organizer (FR-064): kontak, legalitas, rekening pencairan.
return new class extends Migration {
    public function up(): void
    {
        Schema::table('organizer_profiles', function (Blueprint $t) {
            $t->string('contact_phone', 20)->nullable();
            $t->string('legal_doc')->nullable();
            $t->string('bank_name', 40)->nullable();
            $t->string('bank_account_name', 100)->nullable();
            $t->text('bank_account_no')->nullable(); // terenkripsi lewat cast 'encrypted'
        });
    }
    public function down(): void
    {
        Schema::table('organizer_profiles', fn (Blueprint $t) => $t->dropColumn(['contact_phone', 'legal_doc', 'bank_name', 'bank_account_name', 'bank_account_no']));
    }
};
