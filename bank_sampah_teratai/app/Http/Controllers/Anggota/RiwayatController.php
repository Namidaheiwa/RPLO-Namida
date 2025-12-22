<?php
namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use App\Models\Penarikan;
use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $setorans = Transaksi::where('user_id', $userId)->with('jenisSampah')->select('id', 'tanggal_setor as tanggal', 'jenis_sampah_id', 'berat_kg', 'total_harga as jumlah', DB::raw("'setoran' as tipe"))->get();
        $penarikans = Penarikan::where('user_id', $userId)->select('id', 'tanggal_penarikan as tanggal', DB::raw("NULL as jenis_sampah_id"), DB::raw("NULL as berat_kg"), 'jumlah_penarikan as jumlah', DB::raw("'penarikan' as tipe"))->get();
        $riwayats = $setorans->merge($penarikans)->sortByDesc('tanggal');
        $totalPendapatan = $setorans->sum('jumlah'); $totalPenarikan = $penarikans->sum('jumlah');
        $totalSaldo = $totalPendapatan - $totalPenarikan;
        return view('anggota.riwayat.index', compact('riwayats', 'totalSaldo'));
    }
}