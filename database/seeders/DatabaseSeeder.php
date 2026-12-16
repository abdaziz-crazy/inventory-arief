<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- 3 jenis pengguna ----
        // ---- 3 jenis pengguna (password dari .env, atau acak jika kosong) ----
        $akun = [
            ['Super Admin', 'super_admin', config('kios.seed.superadmin')],
            ['Admin',       'admin',       config('kios.seed.admin')],
            ['User',        'user',        config('kios.seed.user')],
        ];

        $emailBaru = [];
        foreach ($akun as [$nama, $role, $cfg]) {
            $pass = $cfg['password'] ?: Str::random(14);
            $emailBaru[] = $cfg['email'];

            User::updateOrCreate(['email' => $cfg['email']], [
                'name' => $nama,
                'password' => Hash::make($pass),
                'role' => $role,
                'is_active' => true,
            ]);

            $this->command->info("{$role}: {$cfg['email']} / {$pass}");
        }

        // Akun contoh lama dinonaktifkan (bukan dihapus, supaya riwayat dan pesanannya aman)
        User::whereIn('email', ['superadmin@kios.test', 'admin@kios.test', 'user@kios.test'])
            ->whereNotIn('email', $emailBaru)
            ->update(['is_active' => false, 'password' => Hash::make(Str::random(32))]);

        // ---- Kategori ----
        $kategori = [];
        foreach (['Elektronik', 'Aksesoris', 'Fashion', 'Perabot', 'Alat Tulis', 'Makanan', 'Minuman', 'Lainnya'] as $nama) {
            $kategori[$nama] = Kategori::firstOrCreate(['nama' => $nama])->id;
        }

        // ---- Contoh barang (5 pertama sama dengan desain) ----
        $barang = [
            ['ASUS VivoBook 14',     'Elektronik', 15, 8500000],
            ['Logitech G733',        'Aksesoris',   8, 2500000],
            ['Keychron K6',          'Aksesoris',  12, 1800000],
            ['Eiger Backpack 30L',   'Fashion',     6,  450000],
            ['Samsung Galaxy A05',   'Elektronik', 20, 1999000],
            ['Mouse Logitech M331',  'Aksesoris',  25,  250000],
            ['Monitor LG 24 inci',   'Elektronik',  9, 1750000],
            ['Kursi Gaming',         'Perabot',     4, 1450000],
            ['Pulpen Standard AE7',  'Alat Tulis', 60,    3500],
            ['Buku Tulis Sidu',      'Alat Tulis', 45,    5000],
            ['Kaos Polos Hitam',     'Fashion',    18,   65000],
            ['Air Mineral 600 ml',   'Minuman',    80,    4000],
            ['Kopi Sachet Kapal Api', 'Minuman',     0,    2000],
            ['Mi Instan Goreng',     'Makanan',    70,    3500],
            ['Powerbank 10000 mAh',  'Elektronik',  0,  180000],
        ];

        $admin = User::where('email', config('kios.seed.admin.email'))->first();
        foreach ($barang as $i => [$nama, $kat, $stok, $harga]) {
            $b = Barang::firstOrCreate(['kode' => 'BRG-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT)], [
                'nama' => $nama,
                'kategori_id' => $kategori[$kat],
                'stok' => $stok,
                'stok_minimum' => 10,
                'harga' => $harga,
            ]);

            if ($b->wasRecentlyCreated && $stok > 0) {
                // stok awal dicatat hari ini; grafik berkembang sesuai perubahan stok berikutnya
                StokLog::create([
                    'barang_id' => $b->id,
                    'user_id' => $admin->id,
                    'perubahan' => $stok,
                    'stok_setelah' => $stok,
                    'keterangan' => 'Stok awal',
                ]);
            }
        }
    }
}
