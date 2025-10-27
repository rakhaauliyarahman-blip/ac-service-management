<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('maintenance_schedules');
            $table->foreignId('client_id')->constrained('clients');
            $table->text('alasan');
            $table->dateTime('tanggal_batal');
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('maintenance_cancellations'); }
};
