<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokLog extends Model
{
    protected $fillable = ['barang_id', 'user_id', 'perubahan', 'stok_setelah', 'keterangan'];

    public function barang()
    {
        return $this->belongsTo(Barang::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
