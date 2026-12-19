<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('users',function(Blueprint $t){$t->id();$t->string('name');$t->string('email')->unique();$t->string('password');$t->string('role')->default('admin');$t->timestamps();});
  Schema::create('rooms',function(Blueprint $t){$t->id();$t->string('room_number')->unique();$t->string('room_type');$t->string('floor')->nullable();$t->decimal('rate',14,2)->default(0);$t->string('status')->default('available');$t->timestamps();});
  Schema::create('guests',function(Blueprint $t){$t->id();$t->string('full_name');$t->string('phone')->nullable();$t->string('email')->nullable();$t->string('nationality')->nullable();$t->string('id_number')->nullable();$t->timestamps();});
  Schema::create('reservations',function(Blueprint $t){$t->id();$t->string('guest_name');$t->string('room_number');$t->date('check_in');$t->date('check_out');$t->unsignedInteger('adults')->default(1);$t->string('status')->default('booked');$t->decimal('total_amount',14,2)->default(0);$t->timestamps();});
  Schema::create('payments',function(Blueprint $t){$t->id();$t->string('guest_name');$t->string('reference')->nullable();$t->decimal('amount',14,2);$t->string('method')->default('cash');$t->date('paid_at')->nullable();$t->timestamps();});
  Schema::create('staff',function(Blueprint $t){$t->id();$t->string('full_name');$t->string('job_title');$t->string('phone')->nullable();$t->string('email')->nullable();$t->decimal('salary',14,2)->default(0);$t->timestamps();});
  Schema::create('restaurant_orders',function(Blueprint $t){$t->id();$t->string('item_name');$t->unsignedInteger('quantity')->default(1);$t->decimal('unit_price',14,2)->default(0);$t->string('guest_name')->nullable();$t->string('status')->default('pending');$t->timestamps();});
  Schema::create('inventory',function(Blueprint $t){$t->id();$t->string('item_name');$t->string('category')->nullable();$t->decimal('quantity',12,2)->default(0);$t->string('unit')->default('pcs');$t->decimal('reorder_level',12,2)->default(0);$t->timestamps();});
 }
 public function down(): void { foreach(['inventory','restaurant_orders','staff','payments','reservations','guests','rooms','users'] as $t) Schema::dropIfExists($t); }
};
