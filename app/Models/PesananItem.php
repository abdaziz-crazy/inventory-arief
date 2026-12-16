<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananItem extends Model
{
    protected $fillable = ['pesanan_id', 'barang_id', 'nama', 'harga', 'jumlah', 'subtotal'];

    public function pesanan() { return $this->belongsTo(Pesanan::class); }
    public function barang()  { return $this->belongsTo(Barang::class); }
}