<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Support\Aktivitas;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        Pesanan::kedaluwarsaiOtomatis();

        /** @var \App\Models\User $user */
        $user  = $request->user();
        $query = Pesanan::with(['user', 'items'])->latest();

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        return view('pesanan.index', ['pesanans' => $query->paginate(10)]);
    }

    /* ---------- Sisi pembeli ---------- */

    public function bayar(Request $request, Pesanan $pesanan)
    {
        $this->pastikanAkses($request, $pesanan);
        Pesanan::kedaluwarsaiOtomatis();

        return view('pesanan.bayar', ['pesanan' => $pesanan->fresh('items')]);
    }

    public function unggahBukti(Request $request, Pesanan $pesanan)
    {
        abort_unless($pesanan->user_id === $request->user()->id, 403);

        $request->validate([
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
        ], [
            'bukti.required'   => 'Pilih foto atau tangkapan layar bukti transfer.',
            'bukti.image'      => 'File harus berupa gambar.',
            'bukti.mimes'      => 'Format bukti harus jpg, jpeg, png, atau webp.',
            'bukti.max'        => 'Ukuran bukti maksimal 2 MB.',
            'bukti.dimensions' => 'Dimensi gambar maksimal 4000 x 4000 piksel.',
        ]);

        $file = $request->file('bukti');
        $hash = hash_file('sha256', $file->getRealPath());

        try {
            DB::transaction(function () use ($pesanan, $file, $hash) {
                $p = Pesanan::lockForUpdate()->findOrFail($pesanan->id);

                if ($p->status !== 'menunggu' || $p->status_bayar !== 'belum_bayar'
                    || ! $p->batas_bayar || $p->batas_bayar->isPast()) {
                    throw ValidationException::withMessages(['bukti' => 'Pesanan ini tidak dapat menerima bukti pembayaran (sudah dibayar, sedang diverifikasi, dibatalkan, atau kedaluwarsa).']);
                }

                if (Pesanan::where('bukti_hash', $hash)->where('id', '<>', $p->id)->exists()) {
                    throw ValidationException::withMessages(['bukti' => 'Gambar ini sudah pernah dipakai sebagai bukti pembayaran lain.']);
                }

                if ($p->bukti_bayar) {
                    Storage::disk('local')->delete($p->bukti_bayar);
                }

                $p->forceFill([
                    'bukti_bayar'   => $file->store('bukti-bayar', 'local'), // disk privat, tidak bisa dibuka lewat URL
                    'bukti_hash'    => $hash,
                    'status_bayar'  => 'menunggu_verifikasi',
                    'catatan_bayar' => null,
                ])->save();
            });
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages(['bukti' => 'Gambar ini sudah pernah dipakai sebagai bukti pembayaran lain.']);
        }

        Aktivitas::catat('pembayaran_bukti', "Mengunggah bukti pembayaran {$pesanan->kode}");

        return redirect()->route('pesanan.bayar', $pesanan)
            ->with('success', 'Bukti diterima. Menunggu verifikasi pengelola.');
    }

    public function lihatBukti(Request $request, Pesanan $pesanan)
    {
        $this->pastikanAkses($request, $pesanan);
        abort_unless($pesanan->bukti_bayar && Storage::disk('local')->exists($pesanan->bukti_bayar), 404);

        return Storage::disk('local')->response($pesanan->bukti_bayar, null, [
            'Cache-Control'          => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /* ---------- Sisi admin ---------- */

    public function konfirmasi(Request $request, Pesanan $pesanan)
    {
        $berhasil = DB::transaction(function () use ($request, $pesanan) {
            $p = Pesanan::lockForUpdate()->find($pesanan->id);

            // Hanya sekali: status dicek ulang setelah baris dikunci
            if (! $p || $p->status !== 'menunggu' || $p->status_bayar !== 'menunggu_verifikasi') {
                return false;
            }

            $p->forceFill([
                'status_bayar'      => 'lunas',
                'dibayar_at'        => now(),
                'diverifikasi_oleh' => $request->user()->id,
                'kunci_bayar'       => null,
                'catatan_bayar'     => null,
            ])->save();

            return true;
        });

        if (! $berhasil) {
            return back()->withErrors(['pesanan' => 'Pembayaran ini sudah diproses atau belum memiliki bukti.']);
        }

        Aktivitas::catat('pembayaran_konfirmasi', "Mengonfirmasi pembayaran {$pesanan->kode} ({$pesanan->total_bayar_rp})");

        return back()->with('success', "Pembayaran {$pesanan->kode} dikonfirmasi.");
    }

    public function tolak(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate(['catatan' => ['required', 'string', 'max:200']]);

        $berhasil = DB::transaction(function () use ($pesanan, $data) {
            $p = Pesanan::lockForUpdate()->find($pesanan->id);

            if (! $p || $p->status !== 'menunggu' || $p->status_bayar !== 'menunggu_verifikasi') {
                return false;
            }

            if ($p->bukti_bayar) {
                Storage::disk('local')->delete($p->bukti_bayar);
            }
            $p->forceFill([
                'status_bayar'  => 'belum_bayar',
                'bukti_bayar'   => null,
                'catatan_bayar' => $data['catatan'],
            ])->save();

            return true;
        });

        if (! $berhasil) {
            return back()->withErrors(['pesanan' => 'Pembayaran ini sudah diproses atau belum memiliki bukti.']);
        }

        Aktivitas::catat('pembayaran_tolak', "Menolak bukti pembayaran {$pesanan->kode}: {$data['catatan']}");

        return back()->with('success', "Bukti {$pesanan->kode} ditolak. Pembeli dapat mengunggah ulang.");
    }

    public function selesai(Pesanan $pesanan)
    {
        if ($pesanan->status !== 'menunggu' || $pesanan->status_bayar !== 'lunas') {
            return back()->withErrors(['pesanan' => 'Pesanan hanya dapat diselesaikan setelah pembayaran lunas.']);
        }

        $pesanan->update(['status' => 'selesai']);
        Aktivitas::catat('pesanan_selesai', "Menyelesaikan pesanan {$pesanan->kode}");

        return back()->with('success', "Pesanan {$pesanan->kode} ditandai selesai.");
    }

    /* ---------- Pembatalan (pembeli dan admin) ---------- */

    public function batal(Request $request, Pesanan $pesanan)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $this->pastikanAkses($request, $pesanan);

        $berhasil = DB::transaction(function () use ($pesanan, $user) {
            $p = Pesanan::with('items')->lockForUpdate()->find($pesanan->id);

            if (! $p || $p->status !== 'menunggu') {
                return false;
            }

            // Pembeli hanya boleh membatalkan yang belum dibayar; admin juga yang sedang diverifikasi
            $boleh = $p->status_bayar === 'belum_bayar'
                || ($user->isAdmin() && $p->status_bayar === 'menunggu_verifikasi');
            if (! $boleh) {
                return false;
            }

            $p->kembalikanStok('Pembatalan', $user->id);
            $p->forceFill(['status' => 'dibatalkan', 'status_bayar' => 'dibatalkan', 'kunci_bayar' => null])->save();

            return true;
        });

        if (! $berhasil) {
            return back()->withErrors(['pesanan' => 'Pesanan ini tidak dapat dibatalkan. Pesanan yang sudah dibayar tidak dapat dibatalkan, dan yang sedang diverifikasi hanya dapat dibatalkan pengelola.']);
        }

        Aktivitas::catat('pesanan_batal', "Membatalkan pesanan {$pesanan->kode}");

        return back()->with('success', "Pesanan {$pesanan->kode} dibatalkan, stok dikembalikan.");
    }

    private function pastikanAkses(Request $request, Pesanan $pesanan): void
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        abort_unless($user->isAdmin() || $pesanan->user_id === $user->id, 403);
    }
}