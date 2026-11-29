<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            $table->string('booking_reference')->unique();

            $table->foreignId('guest_id')
                ->constrained('guests')
                ->restrictOnDelete();

            $table->foreignId('room_id')
                ->constrained('rooms')
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('check_in');
            $table->date('check_out');

            $table->unsignedInteger('guest_count');

            $table->boolean('has_aircon');

            // Preserve the price agreed upon at booking time.
            $table->decimal('nightly_rate', 10, 2);
            $table->decimal('total_amount', 10, 2);

            $table->enum('booking_source', [
                'online',
                'walk_in',
            ]);

            $table->enum('status', [
                'pending',
                'approved',
                'confirmed',
                'checked_in',
                'checked_out',
                'cancellation_requested',
                'cancelled',
                'rejected',
            ])->default('pending');

            $table->timestamps();

            $table->index(['room_id', 'check_in', 'check_out']);
            $table->index(['status', 'check_in']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
