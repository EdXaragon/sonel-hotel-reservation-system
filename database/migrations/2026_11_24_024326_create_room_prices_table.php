<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_prices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('room_type_id')
                ->constrained('room_types')
                ->restrictOnDelete();

            $table->boolean('has_aircon');

            $table->decimal('nightly_rate', 10, 2);

            $table->timestamps();

            $table->unique(
                ['room_type_id', 'has_aircon'],
                'room_type_aircon_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_prices');
    }
};
