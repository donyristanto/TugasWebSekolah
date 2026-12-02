<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_tamu', function (Blueprint $table) {
            $table->renameColumn('name', 'nama');
            $table->renameColumn('organization', 'instansi');
            $table->renameColumn('phone', 'nomor_telepon');
            $table->renameColumn('visitor_status', 'status_pengunjung');
            $table->renameColumn('address', 'alamat');
            $table->renameColumn('host', 'pihak_yg_dituju');
            $table->renameColumn('purpose', 'tujuan');
            $table->renameColumn('notes', 'keterangan');
            $table->renameColumn('visited_at', 'waktu_kunjungan');
        });
    }

    public function down(): void
    {
        Schema::table('tb_tamu', function (Blueprint $table) {
            $table->renameColumn('nama', 'name');
            $table->renameColumn('instansi', 'organization');
            $table->renameColumn('nomor_telepon', 'phone');
            $table->renameColumn('status_pengunjung', 'visitor_status');
            $table->renameColumn('alamat', 'address');
            $table->renameColumn('pihak_yg_dituju', 'host');
            $table->renameColumn('tujuan', 'purpose');
            $table->renameColumn('keterangan', 'notes');
            $table->renameColumn('waktu_kunjungan', 'visited_at');
        });
    }
};
