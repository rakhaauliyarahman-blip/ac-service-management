<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('location_id')->constrained('client_locations');
            $table->string('kode_unit')->unique();
            $table->string('merk');
            $table->string('tipe');
            $table->string('kapasitas');
            $table->string('kondisi');
            $table->date('tanggal_pemasangan');
            $table->enum('status', ['aktif', 'nonaktif']);
            $table->date('last_maintenance')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('units'); }
};
