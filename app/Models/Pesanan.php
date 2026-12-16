<?php

namespace App\Models;

use App\Support\Aktivitas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pesanan extends Model
{
    // Kolom bukti dan verifikasi sengaja tidak di sini; diisi lewat forceFill di controller
    protected $fillable = [
        'kode', 'user_id', 'total', 'status',
        'kode_unik', 'total_bayar', 'status_bayar', 'batas_bayar', 'kunci_bayar',
    ];

    protected $casts = [
        'batas_bayar' => 'datetime',
        'dibayar_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function items()
    {
        return $this->hasMany(PesananItem::class);
    }

    public function getTotalRpAttribute(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function getTotalBayarRpAttribute(): string
    {
        return 'Rp ' . number_format($this->total_bayar ?? $this->total, 0, ',', '.');
    }

    /** Kembalikan stok semua item (dipakai saat batal dan kedaluwarsa). Panggil di dalam transaksi. */
    public function kembalikanStok(string $keterangan, ?int $userId): void
    {
        foreach ($this->items as $item) {
            $barang = $item->barang_id ? Barang::withTrashed()->lockForUpdate()->find($item->barang_id) : null;
            if (! $barang) {
                continue;
            }
            $barang->increment('stok', $item->jumlah);

            if (! $barang->trashed()) {
                StokLog::create([
                    'barang_id'    => $barang->id,
                    'user_id'      => $userId,
                    'perubahan'    => $item->jumlah,
                    'stok_setelah' => $barang->stok,
                    'keterangan'   => $keterangan . ' ' . $this->kode,
                ]);
            }
        }
    }

    /** Batalkan pesanan yang melewati batas bayar dan lepaskan nominal uniknya. */
    public static function kedaluwarsaiOtomatis(): int
    {
        $ids = static::where('status', 'menunggu')
            ->where('status_bayar', 'belum_bayar')
            ->where('batas_bayar', '<', now())
            ->pluck('id');

        $jumlah = 0;
        foreach ($ids as $id) {
            DB::transaction(function () use ($id, &$jumlah) {
                $p = static::with('items')->lockForUpdate()->find($id);

                if (! $p || $p->status !== 'menunggu' || $p->status_bayar !== 'belum_bayar'
                    || ! $p->batas_bayar || $p->batas_bayar->isFuture()) {
                    return;
                }

                $p->kembalikanStok('Kedaluwarsa', null);
                $p->forceFill(['status' => 'dibatalkan', 'status_bayar' => 'kedaluwarsa', 'kunci_bayar' => null])->save();
                Aktivitas::catat('pesanan_kedaluwarsa', "Pesanan {$p->kode} kedaluwarsa karena belum dibayar", $p->user_id);
                $jumlah++;
            });
        }

        return $jumlah;
    }
}