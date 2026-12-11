<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// E-ticket, peserta, check-in, panitia, sesi, dan audit (PRD subbab 5.1).
return new class extends Migration {
    public function up(): void
    {
        Schema::table('events', fn (Blueprint $t) => $t->text('review_note')->nullable());
        Schema::table('organizer_profiles', fn (Blueprint $t) => $t->timestamp('verified_at')->nullable());
        Schema::table('bookings', fn (Blueprint $t) => $t->timestamp('terms_accepted_at')->nullable());

        Schema::create('event_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->string('title')->default('Sesi utama');
            $t->dateTime('starts_at');
            $t->dateTime('ends_at')->nullable();
            $t->timestamps();
        });

        Schema::create('attendees', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_item_id')->constrained()->cascadeOnDelete();
            $t->string('holder_name');
            $t->string('holder_email');
            $t->string('holder_phone', 20)->nullable();
            $t->timestamps();
        });

        Schema::create('attendee_answers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attendee_id')->constrained()->cascadeOnDelete();
            $t->foreignId('event_question_id')->constrained('event_questions')->cascadeOnDelete();
            $t->string('answer', 255)->nullable();
        });

        Schema::create('e_tickets', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attendee_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('ticket_code', 20)->unique();
            $t->string('qr_token', 64)->unique();
            $t->enum('status', ['Valid', 'Used', 'Cancelled'])->default('Valid');
            $t->dateTime('issued_at');
        });

        Schema::create('check_ins', function (Blueprint $t) {
            $t->id();
            $t->foreignId('e_ticket_id')->constrained('e_tickets')->cascadeOnDelete();
            $t->foreignId('event_session_id')->constrained('event_sessions')->cascadeOnDelete();
            $t->foreignId('staff_id')->constrained('users');
            $t->string('gate', 60)->nullable();
            $t->dateTime('checkin_time');
            // Satu check-in per tiket per sesi; dijaga oleh database, bukan hanya aplikasi.
            $t->unique(['e_ticket_id', 'event_session_id']);
        });

        Schema::create('event_staff', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->foreignId('staff_id')->constrained('users')->cascadeOnDelete();
            $t->string('gate', 60)->nullable();
            $t->dateTime('assigned_at');
            $t->unique(['event_id', 'staff_id']);
        });

        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('activity');
            $t->text('description')->nullable();
            $t->string('ip_address', 45)->nullable();
            $t->dateTime('created_at');
        });

        // Acara yang sudah ada otomatis mendapat satu sesi.
        foreach (DB::table('events')->get() as $e) {
            DB::table('event_sessions')->insert([
                'event_id' => $e->id, 'title' => 'Sesi utama', 'starts_at' => $e->start_date,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        foreach (['activity_logs', 'event_staff', 'check_ins', 'e_tickets', 'attendee_answers', 'attendees', 'event_sessions'] as $x) Schema::dropIfExists($x);
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn('terms_accepted_at'));
        Schema::table('organizer_profiles', fn (Blueprint $t) => $t->dropColumn('verified_at'));
        Schema::table('events', fn (Blueprint $t) => $t->dropColumn('review_note'));
    }
};
