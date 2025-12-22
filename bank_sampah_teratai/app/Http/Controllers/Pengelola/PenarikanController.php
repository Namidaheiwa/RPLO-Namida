<?php
namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Penarikan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenarikanController extends Controller
{
    public function index() { $penarikans = Penarikan::with(['user', 'pengelola'])->latest()->paginate(10); return view('pengelola.penarikan.index', compact('penarikans')); }
    public function create()
    {
        $anggota = User::where('role', 'anggota')
            ->select('users.*', DB::raw('(SELECT SUM(total_harga) FROM transaksis WHERE transaksis.user_id = users.id) as total_pendapatan'), DB::raw('(SELECT SUM(jumlah_penarikan) FROM penarikans WHERE penarikans.user_id = users.id) as total_penarikan'))
            ->orderBy('name')->get();
        $anggotaDenganSaldo = $anggota->map(function ($user) { $user->saldo_bersih = ($user->total_pendapatan ?? 0) - ($user->total_penarikan ?? 0); return $user; })->filter(function ($user) { return $user->saldo_bersih > 0; });
        return view('pengelola.penarikan.create', compact('anggotaDenganSaldo'));
    }
    public function store(Request $request)
    {
        $request->validate(['user_id' => 'required|exists:users,id', 'jumlah_penarikan' => 'required|integer|min:1', 'keterangan' => 'nullable|string']);
        $anggota = User::find($request->user_id);
        $totalPendapatan = $anggota->transaksis()->sum('total_harga'); $totalPenarikan = $anggota->penarikans()->sum('jumlah_penarikan'); $saldoSaatIni = $totalPendapatan - $totalPenarikan;
        if ($request->jumlah_penarikan > $saldoSaatIni) { return redirect()->back()->withInput()->with('error', 'Gagal! Jumlah penarikan (Rp ' . number_format($request->jumlah_penarikan) . ') melebihi saldo anggota saat ini (Rp ' . number_format($saldoSaatIni) . ').'); }
        Penarikan::create(['user_id' => $request->user_id, 'jumlah_penarikan' => $request->jumlah_penarikan, 'keterangan' => $request->keterangan, 'tanggal_penarikan' => now(), 'pengelola_id' => Auth::id()]);
        return redirect()->route('pengelola.penarikan.index')->with('success', 'Penarikan saldo berhasil dicatat.');
    }
}