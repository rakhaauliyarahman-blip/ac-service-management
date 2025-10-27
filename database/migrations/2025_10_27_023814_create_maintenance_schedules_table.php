<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('unit_id')->constrained('units');
            $table->foreignId('location_id')->constrained('client_locations');
            $table->foreignId('technician_id')->constrained('employees');
            $table->dateTime('tanggal_jadwal');
            $table->enum('status', [
                'menunggu', 'dijadwalkan', 'dalam_proses', 'selesai_servis',
                'menunggu_verifikasi', 'selesai', 'menunggu_persetujuan', 'dibatalkan_oleh_klien', 'revisi'
            ]);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('maintenance_schedules'); }
};
