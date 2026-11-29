<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservation_cancellations', function (Blueprint $table) {
            // Temporarily remove the foreign key.
            $table->dropForeign(['reservation_id']);

            // Remove the unique index.
            $table->dropUnique('reservation_cancellations_reservation_id_unique');

            // Add a normal index instead.
            $table->index('reservation_id');

            // Restore the foreign key.
            $table->foreign('reservation_id')
                ->references('id')
                ->on('reservations')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reservation_cancellations', function (Blueprint $table) {
            $table->dropForeign(['reservation_id']);

            $table->dropIndex(['reservation_id']);

            $table->unique('reservation_id');

            $table->foreign('reservation_id')
                ->references('id')
                ->on('reservations')
                ->restrictOnDelete();
        });
    }
};