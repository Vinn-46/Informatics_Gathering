<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            // Langkah 1 registrasi
            $table->string('nrp')->unique();
            $table->string('program_studi');
            $table->string('no_telp', 20);
            $table->string('alergi', 1000)->default('Tidak Ada');
            $table->string('pola_makan')->default('normal'); // normal | vegetarian | vegan

            // Verifikasi data
            $table->string('status_data')->default('menunggu'); // menunggu | terverifikasi | ditolak
            $table->text('notes_data')->nullable();

            // Langkah 2 registrasi
            $table->string('payment_proof_path')->nullable();
            $table->string('status_payment')->default('belum_bayar'); // belum_bayar | menunggu | terverifikasi | ditolak
            $table->text('notes_payment')->nullable();
            $table->timestamp('proof_uploaded_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};