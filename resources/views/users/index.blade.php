@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
<div class="page-title">
    <h2>Kelola Pengguna</h2>
    <div style="display:flex;gap:10px">
        <a class="btn light" href="{{ route('users.terhapus') }}"><i class="bi bi-trash3"></i> Pengguna Terhapus</a>
        <a class="btn blue" href="{{ route('users.create') }}"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
    </div>
</div>
<section class="card"><div class="table-wrap"><table>
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($users as $u)
        <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td>
            <td><span class="badge b-role-{{ $u->role }}">{{ $u->roleLabel() }}</span></td>
            <td><span class="badge {{ $u->is_active ? 'b-tersedia' : 'b-habis' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td><div class="act">
                <a class="e" href="{{ route('users.edit', $u) }}" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                @if($u->id !== auth()->id())
                <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna {{ addslashes($u->name) }}?')">
                    @csrf @method('DELETE')<button class="d" type="submit" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                </form>
                @endif
            </div></td></tr>
    @endforeach
    </tbody>
</table></div></section>
@endsection
