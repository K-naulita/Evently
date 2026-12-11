<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('roles',fn(Blueprint $t)=>[$t->id(),$t->string('role_name')->unique(),$t->string('description')->nullable()]);
  Schema::create('users',function(Blueprint $t){$t->id();$t->foreignId('role_id')->constrained();$t->string('name');$t->string('email')->unique();$t->string('password');$t->string('phone',20);$t->string('status')->default('active');$t->timestamp('email_verified_at')->nullable();$t->rememberToken();$t->timestamps();});
  Schema::create('organizer_profiles',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained();$t->string('org_name');$t->string('verification_status')->default('pending');$t->enum('commission_type',['percent','flat'])->default('percent');$t->decimal('commission_value',10,2)->default(5);$t->timestamps();});
  Schema::create('event_categories',function(Blueprint $t){$t->id();$t->string('category_name');$t->string('slug')->unique();});
  Schema::create('events',function(Blueprint $t){$t->id();$t->foreignId('organizer_id')->constrained('organizer_profiles');$t->foreignId('category_id')->constrained('event_categories');
   $t->string('title');$t->string('slug')->unique();$t->text('description');$t->enum('mode',['offline','online'])->default('offline');$t->string('venue')->nullable();$t->string('city')->nullable();
   $t->dateTime('start_date');$t->unsignedTinyInteger('age_limit')->default(0);$t->text('terms')->nullable();
   $t->enum('status',['Draft','Pending Review','Published','Sold Out','Finished','Cancelled'])->default('Draft');$t->enum('review_status',['pending','approved','rejected'])->default('pending');
   $t->unsignedTinyInteger('max_per_account')->default(4);$t->timestamps();$t->softDeletes();});
  Schema::create('ticket_types',function(Blueprint $t){$t->id();$t->foreignId('event_id')->constrained()->cascadeOnDelete();$t->string('name');$t->unsignedInteger('price')->default(0);
   $t->unsignedInteger('quota');$t->unsignedInteger('reserved_qty')->default(0);$t->unsignedInteger('sold_qty')->default(0);$t->dateTime('sale_start');$t->dateTime('sale_end');$t->unsignedTinyInteger('max_per_order')->default(4);$t->string('status')->default('active');});
  Schema::create('bookings',function(Blueprint $t){$t->id();$t->string('booking_code')->unique();$t->foreignId('user_id')->constrained();$t->foreignId('event_id')->constrained();
   $t->unsignedInteger('subtotal');$t->unsignedInteger('service_fee')->default(0);$t->unsignedInteger('tax')->default(0);$t->unsignedInteger('total_amount');
   $t->enum('status',['Pending','Paid','Expired','Cancelled','Refunded'])->default('Pending');$t->dateTime('expired_at')->index();$t->timestamps();$t->index('status');});
  Schema::create('booking_items',function(Blueprint $t){$t->id();$t->foreignId('booking_id')->constrained()->cascadeOnDelete();$t->foreignId('ticket_type_id')->constrained();$t->unsignedInteger('quantity');$t->unsignedInteger('unit_price');$t->unsignedInteger('subtotal');});
 }
 public function down(): void { foreach(['booking_items','bookings','ticket_types','events','event_categories','organizer_profiles','users','roles'] as $x) Schema::dropIfExists($x); }
};
