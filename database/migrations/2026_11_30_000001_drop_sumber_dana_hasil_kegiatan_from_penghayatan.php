<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_penghayatan_n_pengamalan', function (Blueprint $table) {
            if (Schema::hasColumn('laporan_penghayatan_n_pengamalan', 'sumber_dana')) {
                $table->dropColumn('sumber_dana');
            }
            if (Schema::hasColumn('laporan_penghayatan_n_pengamalan', 'hasil_kegiatan')) {
                $table->dropColumn('hasil_kegiatan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('laporan_penghayatan_n_pengamalan', function (Blueprint $table) {
            if (!Schema::hasColumn('laporan_penghayatan_n_pengamalan', 'sumber_dana')) {
                $table->string('sumber_dana')->nullable()->after('catatan');
            }
            if (!Schema::hasColumn('laporan_penghayatan_n_pengamalan', 'hasil_kegiatan')) {
                $table->text('hasil_kegiatan')->nullable()->after('sumber_dana');
            }
        });
    }
};
