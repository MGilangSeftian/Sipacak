<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sub_kegiatan', function (Blueprint $table) {
            $table->string('jenis_pengaturan', 20)
                ->default('translok')
                ->after('nama_sub_kegiatan');
        });
    }

    public function down(): void
    {
        Schema::table('sub_kegiatan', function (Blueprint $table) {
            $table->dropColumn('jenis_pengaturan');
        });
    }
};