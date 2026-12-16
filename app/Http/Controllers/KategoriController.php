<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Support\Aktivitas;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategori.index', [
            'kategoris' => Kategori::withCount('barangs')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama' => ['required', 'string', 'max:100', 'unique:kategoris,nama']]);
        $kategori = Kategori::create($data);
        Aktivitas::catat('kategori_tambah', "Menambah kategori {$kategori->nama}");

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->barangs()->withTrashed()->exists()) {
            return back()->withErrors(['nama' => 'Kategori masih dipakai oleh barang, tidak bisa dihapus.']);
        }
        Aktivitas::catat('kategori_hapus', "Menghapus kategori {$kategori->nama}");
        $kategori->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
