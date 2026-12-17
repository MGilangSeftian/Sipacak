<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_honor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sub_kegiatan_id')
                ->unique()
                ->constrained('sub_kegiatan')
                ->cascadeOnDelete();

            $table->boolean('is_aktif')->default(false);

            $table->date('honor_tanggal_mulai')->nullable();
            $table->date('honor_tanggal_selesai')->nullable();

            $table->unsignedTinyInteger('bulan_bayar')->nullable();

            $table->string('satuan', 100)->nullable();

            $table->decimal('harga_satuan', 15, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_honor');
    }
};