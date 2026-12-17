<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu paket upload Excel per kegiatan / sub kegiatan (identitas pihak kedua/PPK ikut tersimpan di sini).
        Schema::create('administrasi_bast', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatan')->cascadeOnDelete();
            $table->foreignId('sub_kegiatan_id')->nullable()->constrained('sub_kegiatan')->cascadeOnDelete();
            $table->string('nama_ppk', 150);
            $table->string('nip_ppk', 30);
            $table->string('jabatan_ppk', 150)->default('Pejabat Pembuat Komitmen');
            $table->string('unit_kerja', 150)->default('BPS Kabupaten Ogan Ilir');
            $table->string('alamat_unit_kerja', 255)->default('Jalan Palembang-Prabumulih KM 32');
            $table->string('file_excel_path')->nullable();
            $table->string('file_excel_original_name')->nullable();
            $table->dateTime('uploaded_at')->nullable();
            $table->timestamps();

            $table->unique(['kegiatan_id', 'sub_kegiatan_id']);
        });

        // Satu BAST per petugas (penugasan).
        Schema::create('bast', function (Blueprint $table) {
            $table->id();
            $table->foreignId('administrasi_bast_id')->constrained('administrasi_bast')->cascadeOnDelete();
            $table->foreignId('penugasan_id')->constrained('penugasan')->cascadeOnDelete();
            $table->string('nomor_bast', 100);
            $table->date('tanggal_bast');
            $table->string('nik', 20);
            $table->string('alamat', 255);
            $table->string('nomor_perjanjian', 100);
            $table->date('tanggal_perjanjian');
            $table->string('nama_pekerjaan', 255)->nullable();
            $table->json('dokumen');                 // [{nama, jumlah, satuan}, ...] maks 3
            $table->string('file_pdf')->nullable();
            $table->dateTime('generated_at')->nullable();
            $table->timestamps();

            $table->unique(['administrasi_bast_id', 'penugasan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bast');
        Schema::dropIfExists('administrasi_bast');
    }
};