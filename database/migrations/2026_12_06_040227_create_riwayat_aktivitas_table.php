<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permintaan_outbound_id')
                ->nullable()
                ->constrained('permintaan_outbounds')
                ->nullOnDelete();
            $table->string('tipe', 40)->index();
            $table->string('judul');
            $table->text('keterangan');
            $table->string('nama_pemohon');
            $table->string('perusahaan');
            $table->string('admin_name')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_aktivitas');
    }
};
