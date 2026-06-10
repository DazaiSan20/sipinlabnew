<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('lab_name');
            $table->string('session')->nullable();
            $table->date('booking_date')->nullable();
            $table->time('start_time');
            $table->time('end_time');
            $table->text('purpose')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'approved_dosen', 'approved_teknisi', 'confirmed', 'rejected', 'cancelled'])->default('pending');
            $table->foreignId('approved_by_dosen')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at_dosen')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
