<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_kader_pokja1', function (Blueprint $table) {
            if (!Schema::hasColumn('laporan_kader_pokja1', 'jumlah_kader')) {
                $table->integer('jumlah_kader')->nullable()->after('kader_khusus');
            }
            $table->integer('kader_umum')->nullable()->change();
            $table->integer('kader_khusus')->nullable()->change();
        });

        DB::statement('
            UPDATE laporan_kader_pokja1
            SET jumlah_kader = COALESCE(kader_umum, 0) + COALESCE(kader_khusus, 0)
            WHERE kader_umum IS NOT NULL OR kader_khusus IS NOT NULL
        ');
    }

    public function down(): void
    {
        Schema::table('laporan_kader_pokja1', function (Blueprint $table) {
            if (Schema::hasColumn('laporan_kader_pokja1', 'jumlah_kader')) {
                $table->dropColumn('jumlah_kader');
            }
        });
    }
};
