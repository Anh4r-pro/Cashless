<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Batas belanja non-makanan BULANAN — pelengkap batas harian yang sudah ada:
 * batas harian saja tidak mencegah santri mengumpulkan jajan non-makanan
 * sedikit demi sedikit sampai total sebulan jadi besar.
 *
 * Nilai sekolah bawaan sengaja dipasang BESAR (Rp10 juta), bukan angka kecil
 * seperti Rp100.000 yang sebetulnya diinginkan admin: produksi sudah berjalan
 * dengan `nonmakanan_aktif=1`, jadi batas kecil yang langsung aktif saat
 * migrasi ini jalan bisa mendadak menolak belanja non-makanan santri yang
 * bulan ini sudah lewat Rp100.000 — persis insiden yang pernah terjadi saat
 * cache ditulis root (lihat storage-wajib-www-data). Admin yang menurunkannya
 * ke angka yang benar-benar diinginkan lewat layar Pengaturan, bukan migrasi
 * ini yang menebak kapan itu aman dilakukan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('golongan', function (Blueprint $t) {
            $t->bigInteger('max_nonmakanan_bulanan')->nullable()->after('max_nonmakanan_transaksi');
        });
        DB::table('settings')->updateOrInsert(['key' => 'max_nonmakanan_bulanan'], ['value' => 10000000]);
    }

    public function down(): void
    {
        Schema::table('golongan', function (Blueprint $t) {
            $t->dropColumn('max_nonmakanan_bulanan');
        });
        DB::table('settings')->where('key', 'max_nonmakanan_bulanan')->delete();
    }
};
