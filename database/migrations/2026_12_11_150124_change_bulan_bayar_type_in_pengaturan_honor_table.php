<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan_honor', function (Blueprint $table) {
            $table->string('bulan_bayar', 7)
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan_honor', function (Blueprint $table) {
            $table->unsignedTinyInteger('bulan_bayar')
                ->nullable()
                ->change();
        });
    }
};