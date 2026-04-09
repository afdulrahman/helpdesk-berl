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
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        
        // Siapa yang lapor? (Relasi ke users)
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        
        $table->string('judul_keluhan'); // Contoh: "Printer Macet"
        $table->text('deskripsi');       // Detail keluhan
        $table->string('foto_bukti')->nullable(); // Foto error (boleh kosong)
        $table->string('lokasi_ruangan'); // Contoh: "Ruang Meeting 2"
        
        // Status Tiket
        $table->enum('status', ['pending', 'diproses', 'selesai', 'ditolak'])->default('pending');
        
        // Prioritas (Biar teknisi tau mana yang darurat)
        $table->enum('prioritas', ['biasa', 'penting', 'darurat'])->default('biasa');

        // Siapa teknisi yang ngerjain? (Boleh kosong kalo belum diambil)
        $table->foreignId('teknisi_id')->nullable()->constrained('users');
        
        $table->text('catatan_teknisi')->nullable(); // Solusi/Laporan teknisi

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
