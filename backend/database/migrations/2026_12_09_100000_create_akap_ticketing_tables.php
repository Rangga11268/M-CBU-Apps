<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 25)->nullable()->after('email');
            $table->string('role', 20)->default('passenger')->after('password'); // passenger, crew, admin
            $table->string('avatar_url')->nullable()->after('role');
        });

        Schema::create('buses', function (Blueprint $table) {
            $table->id();
            $table->string('fleet_code', 20)->unique();
            $table->string('plate_number', 20)->unique();
            $table->string('operator_brand', 20)->default('MGI'); // MGI | CBU
            $table->string('bus_class', 30); // ac, ac_ekonomi, ac_bisnis, patas_ac, executive, sleeper
            $table->unsignedInteger('total_seats');
            $table->json('facilities');
            $table->json('seat_layout');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('origin_city', 100);
            $table->string('destination_city', 100);
            $table->unsignedInteger('estimated_duration_minutes');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('route_stops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->cascadeOnDelete();
            $table->string('stop_name', 120);
            $table->string('stop_type', 20); // pickup | dropoff
            $table->unsignedInteger('sequence_order');
            $table->integer('offset_minutes')->default(0);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_id')->constrained()->cascadeOnDelete();
            $table->foreignId('route_id')->constrained()->cascadeOnDelete();
            $table->timestamp('departure_at');
            $table->timestamp('arrival_estimate_at');
            $table->unsignedInteger('price');
            $table->string('status', 20)->default('scheduled'); // scheduled, boarding, departed, arrived, cancelled
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pickup_stop_id')->constrained('route_stops');
            $table->foreignId('dropoff_stop_id')->constrained('route_stops');
            $table->unsignedInteger('total_amount');
            $table->string('status', 25)->default('pending_payment'); // pending_payment, paid, checked_in, expired, cancelled
            $table->timestamp('locked_until')->nullable();
            $table->string('qr_token', 64)->unique();
            $table->timestamps();
        });

        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->string('seat_number', 10);
            $table->string('passenger_name', 120);
            $table->string('passenger_phone', 25);
            $table->string('passenger_gender', 1)->default('L'); // L | P
            $table->timestamps();

            $table->index(['schedule_id', 'seat_number']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('gateway_reference', 100)->nullable();
            $table->string('payment_method', 30); // qris, va_bca, va_mandiri, va_bri
            $table->unsignedInteger('amount');
            $table->string('status', 20)->default('pending'); // pending, settlement, expire, failed
            $table->timestamp('paid_at')->nullable();
            $table->json('raw_payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('booking_seats');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('route_stops');
        Schema::dropIfExists('routes');
        Schema::dropIfExists('buses');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role', 'avatar_url']);
        });
    }
};
