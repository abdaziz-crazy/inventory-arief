<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->unsignedSmallInteger('kode_unik')->default(0)->after('total');
            $table->unsignedBigInteger('total_bayar')->nullable()->after('kode_unik');
            $table->string('status_bayar', 20)->default('belum_bayar')->after('status');
            $table->timestamp('batas_bayar')->nullable();
            $table->unsignedBigInteger('kunci_bayar')->nullable()->unique(); // nominal yang sedang aktif
            $table->string('bukti_bayar')->nullable();
            $table->char('bukti_hash', 64)->nullable()->unique();
            $table->timestamp('dibayar_at')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->string('catatan_bayar', 200)->nullable();
            $table->index('total_bayar');
        });

        // Pesanan lama: anggap lunas jika sudah selesai, dan beri batas 1 hari bagi yang masih menunggu
        DB::table('pesanans')->update(['total_bayar' => DB::raw('total')]);
        DB::table('pesanans')->where('status', 'selesai')->update(['status_bayar' => 'lunas', 'dibayar_at' => DB::raw('updated_at')]);
        DB::table('pesanans')->where('status', 'dibatalkan')->update(['status_bayar' => 'dibatalkan']);
        DB::table('pesanans')->where('status', 'menunggu')->update(['batas_bayar' => now()->addDay()]);
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diverifikasi_oleh');
            $table->dropColumn(['kode_unik', 'total_bayar', 'status_bayar', 'batas_bayar', 'kunci_bayar',
                'bukti_bayar', 'bukti_hash', 'dibayar_at', 'catatan_bayar']);
        });
    }
};