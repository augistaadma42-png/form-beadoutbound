<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('permintaan_outbounds', function (Blueprint $table) {
            $table->string('status', 20)->default('BARU')->index()->after('jumlah_peserta');
        });

        DB::table('permintaan_outbounds')
            ->whereNull('status')
            ->orWhere('status', '')
            ->update(['status' => 'BARU']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permintaan_outbounds', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
