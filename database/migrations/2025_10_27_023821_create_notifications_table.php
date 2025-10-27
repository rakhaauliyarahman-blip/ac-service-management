<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('maintenance_schedules');
            $table->string('recipient_email');
            $table->enum('type', ['reminder', 'confirmation', 'cancellation', 'reschedule']);
            $table->enum('status', ['sent', 'pending', 'read']);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('notifications'); }
};
