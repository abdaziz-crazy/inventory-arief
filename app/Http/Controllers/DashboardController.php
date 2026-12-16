<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $total    = Barang::count();
        $tersedia = Barang::whereColumn('stok', '>', 'stok_minimum')->count();
        $menipis  = Barang::where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum')->count();
        $baru     = Barang::where('created_at', '>=', now()->subDays(7))->count();

        $stat = [
            'total'    => $total,
            'tersedia' => $tersedia,
            'menipis'  => $menipis,
            'kategori' => Kategori::count(),
            'tumbuh'   => $total ? round($baru / $total * 100) : 0,
            'p_tersedia' => $total ? round($tersedia / $total * 100) : 0,
            'p_menipis'  => $total ? round($menipis / $total * 100) : 0,
        ];

        // Grafik: total stok di akhir tiap hari = stok sekarang - perubahan setelah hari itu
        $days  = in_array((int) $request->days, [7, 14, 30], true) ? (int) $request->days : 7;
        $now   = (int) Barang::sum('stok');
        $label = [];
        $data  = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $hari   = now()->subDays($i);
            $sesudah = (int) StokLog::where('created_at', '>', $hari->copy()->endOfDay())->sum('perubahan');
            $label[] = $days === 7 ? $hari->locale('id')->isoFormat('ddd') : $hari->format('d/m');
            $data[]  = max(0, $now - $sesudah);
        }

        $barangs = Barang::with('kategori')
            ->filter($request->only(['q', 'kategori']))
            ->latest()->take(5)->get();

        return view('dashboard', [
            'stat'      => $stat,
            'label'     => $label,
            'data'      => $data,
            'days'      => $days,
            'barangs'   => $barangs,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }
}
