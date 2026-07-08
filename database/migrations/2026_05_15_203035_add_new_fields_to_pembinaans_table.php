<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembinaans', function (Blueprint $table) {
            $table->integer('juz')->nullable()->after('tanggal_setor');
            $table->string('nama_surah')->nullable()->after('juz');
            $table->string('rentang_ayat')->nullable()->after('nama_surah');
            $table->text('keterangan')->nullable()->after('hafalan');
        });
    }

    public function down(): void
    {
        Schema::table('pembinaans', function (Blueprint $table) {
            $table->dropColumn([
                'juz',
                'nama_surah',
                'rentang_ayat',
                'keterangan'
            ]);
        });
    }
};