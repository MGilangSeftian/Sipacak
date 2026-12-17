<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_honor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_id')->constrained('penugasan')->cascadeOnDelete();
            $table->date('tanggal');
            $table->text('laporan');
            $table->unsignedInteger('jumlah');                 // capaian hari itu (dalam satuan honor)
            $table->decimal('harga_satuan', 15, 2)->default(0); // snapshot harga saat input
            $table->decimal('nominal', 15, 2)->default(0);      // jumlah x harga_satuan
            $table->timestamps();

            $table->unique(['penugasan_id', 'tanggal']);
        });

        Schema::create('progress_honor_foto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('progress_honor_id')->constrained('progress_honor')->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('file_path');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedInteger('ukuran')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('gps_accuracy', 8, 2)->nullable();
            $table->dateTime('captured_at')->nullable();
            $table->string('capture_source', 20)->default('gallery');
            $table->string('desa')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('provinsi')->nullable();
            $table->decimal('altitude', 8, 2)->nullable();
            $table->decimal('speed_kmh', 8, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_honor_foto');
        Schema::dropIfExists('progress_honor');
    }
};