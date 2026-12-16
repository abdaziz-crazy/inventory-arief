<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Support\Aktivitas;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $barangs = Barang::with('kategori')
            ->filter($request->only(['q', 'kategori', 'status']))
            ->latest()->paginate(10)->withQueryString();

        return view('barang.index', [
            'barangs'   => $barangs,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('barang.form', [
            'barang'    => new Barang(['stok_minimum' => 10]),
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('barang', 'public');
        }
        $data['kode'] = 'BRG-' . strtoupper(Str::random(6));

        $barang = Barang::create($data);
        $this->catat($barang, $barang->stok, 'Barang baru');
        Aktivitas::catat('barang_tambah', "Menambah barang {$barang->nama} ({$barang->kode}), stok {$barang->stok}");

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('barang.form', [
            'barang'    => $barang,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $this->validated($request);
        $stokLama = $barang->stok;
        $namaLama = $barang->nama;

        if ($request->hasFile('gambar')) {
            if ($barang->gambar) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        $barang->update($data);
        Aktivitas::catat('barang_ubah', "Mengubah barang {$namaLama} (stok {$stokLama} → {$barang->stok})");

        if ($barang->stok !== $stokLama) {
            $this->catat($barang, $barang->stok - $stokLama, 'Stok diubah');
        }

        return redirect()->route('barang.index')->with('success', 'Perubahan barang disimpan.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }
        // catat pengurangan stok agar grafik tetap akurat setelah barang dihapus
        if ($barang->stok > 0) {
            StokLog::create([
                'barang_id'    => $barang->id,
                'user_id'      => Auth::id(),
                'perubahan'    => -$barang->stok,
                'stok_setelah' => 0,
                'keterangan'   => 'Barang dihapus: ' . $barang->nama,
            ]);
        }
        Aktivitas::catat('barang_hapus', "Menghapus barang {$barang->nama} ({$barang->kode})");
        $barang->delete();

        return back()->with('success', 'Barang dihapus.');
    }
    
    public function terhapus()
    {
        return view('barang.terhapus', [
            'barangs' => Barang::onlyTrashed()->with('kategori')->latest('deleted_at')->paginate(10),
        ]);
    }

    public function pulihkan($id)
    {
        $barang = Barang::onlyTrashed()->findOrFail($id);
        $barang->restore();

        if ($barang->stok > 0) {
            $this->catat($barang, $barang->stok, 'Barang dipulihkan');
        }
        Aktivitas::catat('barang_pulihkan', "Memulihkan barang {$barang->nama} ({$barang->kode})");
        return redirect()->route('barang.index')->with('success', 'Barang dipulihkan.');
    }

       private function validated(Request $request): array
    {
        return $request->validate([
            'nama'         => ['required', 'string', 'max:150'],
            'kategori_id'  => ['required', 'exists:kategoris,id'],
            'stok'         => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'harga'        => ['required', 'integer', 'min:0'],
            'gambar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
        ], [
            'gambar.image'      => 'File harus berupa gambar.',
            'gambar.mimes'      => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'        => 'Ukuran gambar maksimal 2 MB.',
            'gambar.dimensions' => 'Dimensi gambar maksimal 4000 x 4000 piksel.',
        ]);
    }

    private function catat(Barang $barang, int $perubahan, string $ket): void
    {
        StokLog::create([
            'barang_id'    => $barang->id,
            'user_id'      => Auth::id(),
            'perubahan'    => $perubahan,
            'stok_setelah' => $barang->stok,
            'keterangan'   => $ket,
        ]);
    }
}
