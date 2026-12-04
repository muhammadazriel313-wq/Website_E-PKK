<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('laporan_program_unggulan')) {
            return;
        }

        Schema::create('laporan_program_unggulan', function (Blueprint $table) {
            $table->id('id_pokja4_bidang4');
            $table->string('uuid')->unique();
            $table->integer('id_user');
            $table->integer('kesehatan')->default(0);
            $table->integer('kelestarian_lingkungan_hidup')->default(0);
            $table->integer('perencanaan_sehat')->default(0);
            $table->text('catatan')->nullable();
            $table->string('status')->default('Proses');
            $table->timestamps();
            $table->integer('id_role');
            $table->integer('id_organization');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_program_unggulan');
    }
};
