@extends('layouts.app')
@section('title', 'Log Aktivitas')

@section('content')
<div class="page-title"><h2>Log Aktivitas</h2></div>
<section class="card">
    <form class="filters table-head" method="GET">
        <input class="input" type="search" name="q" placeholder="Cari deskripsi..." value="{{ request('q') }}">
        <select class="select" name="aksi">
            <option value="">Semua aksi</option>
            @foreach($daftarAksi as $a)<option value="{{ $a }}" @selected(request('aksi') === $a)>{{ $a }}</option>@endforeach
        </select>
        <button class="btn" type="submit">Terapkan</button>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Keterangan</th><th>IP</th></tr></thead>
        <tbody>
        @forelse($logs as $l)
            @php
                $kelas = str_contains($l->aksi, 'gagal') || str_contains($l->aksi, 'diblokir') ? 'b-habis'
                       : (str_contains($l->aksi, 'hapus') ? 'b-menipis' : 'b-tersedia');
            @endphp
            <tr>
                <td>{{ $l->created_at->format('d/m/Y H:i:s') }}</td>
                <td>{{ $l->user->name ?? '-' }}</td>
                <td><span class="badge {{ $kelas }}">{{ $l->aksi }}</span></td>
                <td>{{ $l->deskripsi }}</td>
                <td>{{ $l->ip }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">Belum ada aktivitas tercatat.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $logs->links('pagination.simple') }}
</section>
@endsection