<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('maintenance_schedules');
            $table->foreignId('technician_id')->constrained('employees');
            $table->integer('jumlah_unit_servis');
            $table->text('deskripsi_pekerjaan');
            $table->string('foto_hasil')->nullable();
            $table->string('nota_file')->nullable();
            $table->enum('status_verifikasi', ['menunggu', 'verified', 'revisi']);
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->dateTime('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('maintenance_reports'); }
};
