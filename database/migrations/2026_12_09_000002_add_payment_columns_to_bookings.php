<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('bookings', function (Blueprint $t) {
            $t->string('payment_method', 20)->nullable(); // qris | va | transfer
            $t->timestamp('paid_at')->nullable();
        });
    }
    public function down(): void {
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn(['payment_method', 'paid_at']));
    }
};
