<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use SoftDeletes;
    protected $fillable = ['kode', 'nama', 'kategori_id', 'stok', 'stok_minimum', 'harga', 'gambar'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function logs()
    {
        return $this->hasMany(StokLog::class);
    }

    /** Tersedia | Menipis | Habis */
    public function getStatusAttribute(): string
    {
        if ($this->stok <= 0) {
            return 'Habis';
        }
        return $this->stok <= $this->stok_minimum ? 'Menipis' : 'Tersedia';
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? Storage::disk('public')->url($this->gambar) : null;
    }

    public function getHargaRpAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function scopeFilter($query, array $f)
    {
        return $query
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where('nama', 'like', '%' . $v . '%'))
            ->when($f['kategori'] ?? null, fn ($q, $v) => $q->where('kategori_id', $v))
            ->when($f['status'] ?? null, function ($q, $v) {
                return match ($v) {
                    'habis'    => $q->where('stok', 0),
                    'menipis'  => $q->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum'),
                    'tersedia' => $q->whereColumn('stok', '>', 'stok_minimum'),
                    default    => $q,
                };
            });
    }
}
