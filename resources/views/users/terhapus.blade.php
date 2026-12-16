@extends('layouts.app')
@section('title', 'Pengguna Terhapus')

@section('content')
<div class="page-title">
    <h2>Pengguna Terhapus</h2>
    <a class="btn light" href="{{ route('users.index') }}">← Kembali</a>
</div>
<section class="card"><div class="table-wrap"><table>
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Dihapus</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($users as $u)
        <tr>
            <td>{{ $u->name }}</td><td>{{ $u->email }}</td>
            <td><span class="badge b-role-{{ $u->role }}">{{ $u->roleLabel() }}</span></td>
            <td>{{ $u->deleted_at->format('d/m/Y H:i') }}</td>
            <td>
                <form method="POST" action="{{ route('users.pulihkan', $u->id) }}" onsubmit="return confirm('Pulihkan {{ addslashes($u->name) }}?')">
                    @csrf @method('PATCH')
                    <button class="btn blue" style="height:32px;padding:0 12px" type="submit"><i class="bi bi-arrow-counterclockwise"></i> Pulihkan</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="empty">Tidak ada pengguna di sampah.</td></tr>
    @endforelse
    </tbody>
</table></div></section>
@endsection