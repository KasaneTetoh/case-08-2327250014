<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->foreignId('field_id')
            ->constrained('fields')
            ->restrictOnDelete();

        $table->date('booking_date');

        $table->time('start_time');
        $table->time('end_time');

        $table->decimal('total_price', 12, 2);

        $table->string('status')->default('pending');

        $table->timestamps();

        $table->index([
            'field_id',
            'booking_date',
            'status'
        ]);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
