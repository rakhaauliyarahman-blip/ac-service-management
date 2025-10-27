<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('nik')->unique();
            $table->string('nama');
            $table->string('jabatan');
            $table->enum('role', ['teknisi', 'admin']);
            $table->string('alamat');
            $table->string('no_hp');
            $table->date('tgl_masuk');
            $table->enum('status', ['aktif', 'nonaktif']);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('employees'); }
};
