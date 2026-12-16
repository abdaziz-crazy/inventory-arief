<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokLog;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->only(['kategori', 'status']);

        return view('laporan.index', [
            'barangs'    => Barang::with('kategori')->filter($filter)->orderBy('nama')->get(),
            'kategoris'  => Kategori::orderBy('nama')->get(),
            'nilaiAset'  => (int) Barang::selectRaw('COALESCE(SUM(stok * harga), 0) as total')->value('total'),
            'totalStok'  => (int) Barang::sum('stok'),
            'riwayat'    => StokLog::with(['barang', 'user'])->latest()->take(15)->get(),
        ]);
    }

    public function export(Request $request)
    {
        $rows = Barang::with('kategori')->filter($request->only(['kategori', 'status']))->orderBy('nama')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar terbaca benar di Excel
            fputcsv($out, ['Kode', 'Nama Barang', 'Kategori', 'Stok', 'Harga', 'Status']);
            foreach ($rows as $b) {
                fputcsv($out, [$b->kode, $b->nama, $b->kategori->nama, $b->stok, $b->harga, $b->status]);
            }
            fclose($out);
        }, 'laporan-inventaris-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}
