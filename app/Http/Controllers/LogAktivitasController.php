<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->aksi, fn ($q, $v) => $q->where('aksi', $v))
            ->when($request->q, fn ($q, $v) => $q->where('deskripsi', 'like', '%' . $v . '%'))
            ->latest('id')->paginate(20)->withQueryString();

        return view('log.index', [
            'logs'     => $logs,
            'daftarAksi' => ActivityLog::select('aksi')->distinct()->orderBy('aksi')->pluck('aksi'),
        ]);
    }
}