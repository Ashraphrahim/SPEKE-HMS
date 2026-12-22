<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('booking_reference')->nullable()->unique();
            $table->string('source')->default('admin');
            $table->unsignedBigInteger('guest_id')->nullable()->index();
            $table->text('special_requests')->nullable();
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->text('description')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->unsignedInteger('max_guests')->default(2);
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['description', 'image_url', 'max_guests']);
        });
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['booking_reference', 'source', 'guest_id', 'special_requests']);
        });
    }
};
