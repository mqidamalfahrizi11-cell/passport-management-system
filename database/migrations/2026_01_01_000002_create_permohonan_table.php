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
        Schema::create('permohonan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemohon_id')->constrained('pemohon')->restrictOnDelete();
            $table->string('nomor_permohonan', 50)->unique();
            $table->date('tanggal_permohonan');
            $table->enum('status', ['Menunggu proses', 'Siap diambil', 'Sudah diambil'])->default('Menunggu proses');
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan');
    }
};
