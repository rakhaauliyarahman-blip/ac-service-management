<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients');
            $table->string('nama_lokasi');
            $table->string('alamat');
            $table->string('kontak_lokasi');
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('client_locations'); }
};
