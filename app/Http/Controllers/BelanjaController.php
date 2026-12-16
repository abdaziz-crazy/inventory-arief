<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\StokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Support\Aktivitas;
use Illuminate\Database\UniqueConstraintViolationException;

class BelanjaController extends Controller
{
    public function index(Request $request)
    {
        Pesanan::kedaluwarsaiOtomatis();
        $barangs = Barang::with('kategori')
            ->where('stok', '>', 0)
            ->filter($request->only(['q', 'kategori']))
            ->orderBy('nama')->paginate(12)->withQueryString();

        return view('belanja.index', [
            'barangs'   => $barangs,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

        public function beli(Request $request, Barang $barang)
    {
        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1', 'max:100']]);
        $user = $request->user();

        // Cegah penimbunan stok: maksimal 3 pesanan yang belum dibayar per akun
        Pesanan::kedaluwarsaiOtomatis();
        $tertahan = Pesanan::where('user_id', $user->id)
            ->where('status', 'menunggu')->where('status_bayar', 'belum_bayar')->count();
        if ($tertahan >= 3) {
            return back()->withErrors(['jumlah' => 'Selesaikan dulu pembayaran pesanan Anda yang belum dibayar (maksimal 3 pesanan).']);
        }

        $pesanan = null;
        for ($percobaan = 1; $percobaan <= 3; $percobaan++) {
            try {
                $pesanan = DB::transaction(function () use ($data, $barang, $user) {
                    // kunci baris agar dua pembeli tidak bisa mengambil stok yang sama
                    $b = Barang::lockForUpdate()->findOrFail($barang->id);

                    if ($b->stok < $data['jumlah']) {
                        throw new \RuntimeException("Stok {$b->nama} tidak cukup. Sisa {$b->stok}.");
                    }

                    $b->decrement('stok', $data['jumlah']);
                    $subtotal = $b->harga * $data['jumlah'];
                    [$kode, $bayar] = $this->buatKodeUnik($subtotal);

                    $pesanan = Pesanan::create([
                        'kode'         => 'PSN-' . strtoupper(Str::random(8)),
                        'user_id'      => $user->id,
                        'total'        => $subtotal,
                        'status'       => 'menunggu',
                        'kode_unik'    => $kode,
                        'total_bayar'  => $bayar,
                        'status_bayar' => 'belum_bayar',
                        'batas_bayar'  => now()->addHours((int) config('kios.pembayaran.batas_jam', 24)),
                        'kunci_bayar'  => $bayar,
                    ]);
                    $pesanan->items()->create([
                        'barang_id' => $b->id, 'nama' => $b->nama, 'harga' => $b->harga,
                        'jumlah' => $data['jumlah'], 'subtotal' => $subtotal,
                    ]);

                    StokLog::create([
                        'barang_id' => $b->id, 'user_id' => $user->id,
                        'perubahan' => -$data['jumlah'], 'stok_setelah' => $b->stok,
                        'keterangan' => 'Pembelian ' . $pesanan->kode,
                    ]);
                    Aktivitas::catat('pesanan_buat', "Membeli {$data['jumlah']} × {$b->nama}, pesanan {$pesanan->kode}, bayar {$pesanan->total_bayar_rp}");

                    return $pesanan;
                });
                break;
            } catch (UniqueConstraintViolationException $e) {
                continue; // dua pesanan mendapat nominal sama pada saat bersamaan: ulangi dengan kode baru
            } catch (\RuntimeException $e) {
                return back()->withErrors(['jumlah' => $e->getMessage()]);
            }
        }

        if (! $pesanan) {
            return back()->withErrors(['jumlah' => 'Sistem sedang sibuk, coba lagi sebentar.']);
        }

        return redirect()->route('pesanan.bayar', $pesanan)
            ->with('success', 'Pesanan dibuat. Segera lakukan pembayaran sebelum batas waktu.');
    }

    /** Pilih kode 1-999 sehingga total bayar belum dipakai pesanan aktif atau yang baru lunas. */
    private function buatKodeUnik(int $subtotal): array
    {
        for ($i = 0; $i < 40; $i++) {
            $kode  = random_int(1, 999);
            $bayar = $subtotal + $kode;

            $dipakai = Pesanan::where('kunci_bayar', $bayar)
                ->orWhere(fn ($q) => $q->where('total_bayar', $bayar)->where('dibayar_at', '>=', now()->subDays(3)))
                ->exists();

            if (! $dipakai) {
                return [$kode, $bayar];
            }
        }

        throw new \RuntimeException('Tidak dapat membuat kode pembayaran unik. Coba lagi.');
    }
}
