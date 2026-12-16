@extends('layouts.app')
@section('title', 'Pesanan')

@section('content')
@php
    $admin = auth()->user()->isAdmin();
    $badge = ['menunggu' => 'b-menipis', 'selesai' => 'b-tersedia', 'dibatalkan' => 'b-habis'];
    $peta  = [
        'belum_bayar'         => ['b-menipis', 'Belum dibayar'],
        'menunggu_verifikasi' => ['b-role-admin', 'Menunggu verifikasi'],
        'lunas'               => ['b-tersedia', 'Lunas'],
        'kedaluwarsa'         => ['b-habis', 'Kedaluwarsa'],
        'dibatalkan'          => ['b-habis', 'Dibatalkan'],
    ];
@endphp
<div class="page-title"><h2>{{ $admin ? 'Semua Pesanan' : 'Pesanan Saya' }}</h2></div>

<section class="card">
    <div class="table-wrap"><table>
        <thead><tr>
            <th>Kode</th><th>Tanggal</th>@if($admin)<th>Pembeli</th>@endif
            <th>Barang</th><th>Total bayar</th><th>Pembayaran</th><th>Status</th><th>Aksi</th>
        </tr></thead>
        <tbody>
        @forelse($pesanans as $p)
            @php [$kelasB, $labelB] = $peta[$p->status_bayar] ?? ['b-menipis', $p->status_bayar]; @endphp
            <tr>
                <td>{{ $p->kode }}</td>
                <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                @if($admin)<td>{{ $p->user->name }}</td>@endif
                <td>@foreach($p->items as $i){{ $i->nama }} × {{ $i->jumlah }}<br>@endforeach</td>
                <td>{{ $p->total_bayar_rp }}</td>
                <td>
                    <span class="badge {{ $kelasB }}">{{ $labelB }}</span>
                    @if($p->status === 'menunggu' && $p->status_bayar === 'belum_bayar' && $p->batas_bayar)
                        <br><small>s.d. {{ $p->batas_bayar->format('d/m H:i') }}</small>
                    @endif
                    @if($p->status_bayar === 'belum_bayar' && $p->catatan_bayar)
                        <br><small>Ditolak: {{ $p->catatan_bayar }}</small>
                    @endif
                </td>
                <td><span class="badge {{ $badge[$p->status] }}">{{ ucfirst($p->status) }}</span></td>
                <td>
                    <div class="aksi-kolom">
                        @if(! $admin && $p->status !== 'dibatalkan')
                            <a class="btn blue btn-sm" href="{{ route('pesanan.bayar', $p) }}">{{ $p->status_bayar === 'belum_bayar' ? 'Bayar' : 'Detail' }}</a>
                        @endif

                        @if($p->bukti_bayar)
                            <a class="btn light btn-sm" href="{{ route('pesanan.bukti', $p) }}" target="_blank" rel="noopener">Bukti</a>
                        @endif

                        @if($admin && $p->status === 'menunggu' && $p->status_bayar === 'menunggu_verifikasi')
                            <form method="POST" action="{{ route('pesanan.konfirmasi', $p) }}"
                                  data-confirm="Konfirmasi pembayaran {{ $p->kode }} sebesar {{ $p->total_bayar_rp }}?">
                                @csrf @method('PATCH')
                                <button class="btn blue btn-sm" type="submit">Konfirmasi</button>
                            </form>
                            <form method="POST" action="{{ route('pesanan.tolak', $p) }}">
                                @csrf @method('PATCH')
                                <input class="input input-sm" name="catatan" placeholder="Alasan tolak" maxlength="200" required>
                                <button class="btn light btn-sm" type="submit">Tolak</button>
                            </form>
                        @endif

                        @if($admin && $p->status === 'menunggu' && $p->status_bayar === 'lunas')
                            <form method="POST" action="{{ route('pesanan.selesai', $p) }}">
                                @csrf @method('PATCH')
                                <button class="btn blue btn-sm" type="submit">Selesai</button>
                            </form>
                        @endif

                        @if($p->status === 'menunggu' && ($p->status_bayar === 'belum_bayar' || ($admin && $p->status_bayar === 'menunggu_verifikasi')))
                            <form method="POST" action="{{ route('pesanan.batal', $p) }}" data-confirm="Batalkan pesanan {{ $p->kode }}?">
                                @csrf @method('PATCH')
                                <button class="btn light btn-sm" style="color:#b91c1c" type="submit">Batalkan</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ $admin ? 8 : 7 }}" class="empty">Belum ada pesanan. @unless($admin)<a href="{{ route('belanja.index') }}" style="color:var(--blue);font-weight:600">Mulai belanja</a>@endunless</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $pesanans->links('pagination.simple') }}
</section>
@endsection