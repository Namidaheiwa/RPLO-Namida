<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\JenisSampah;
use App\Models\Transaksi;
use App\Models\Penarikan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;
        $data = [];

        if ($role == 'admin') {
            $data['total_admin'] = User::where('role', 'admin')->count();
            $data['total_pengelola'] = User::where('role', 'pengelola')->count();
            $data['total_anggota'] = User::where('role', 'anggota')->count();
            $data['total_jenis_sampah'] = JenisSampah::count();
        } elseif ($role == 'pengelola') {
            $today = Carbon::today();
            $startOfMonth = Carbon::now()->startOfMonth();
            $data['setoran_hari_ini'] = Transaksi::whereDate('tanggal_setor', $today)->count();
            $data['berat_hari_ini'] = Transaksi::whereDate('tanggal_setor', $today)->sum('berat_kg');
            $data['rupiah_hari_ini'] = Transaksi::whereDate('tanggal_setor', $today)->sum('total_harga');
            $data['rupiah_bulan_ini'] = Transaksi::where('tanggal_setor', '>=', $startOfMonth)->sum('total_harga');
        } elseif ($role == 'anggota') {
            $userId = Auth::id();
            $transaksiUser = Transaksi::where('user_id', $userId);
            $penarikanUser = Penarikan::where('user_id', $userId);
            $totalPendapatan = $transaksiUser->sum('total_harga');
            $totalPenarikan = $penarikanUser->sum('jumlah_penarikan');
            $data['total_saldo'] = $totalPendapatan - $totalPenarikan;
            $data['total_setoran_berat'] = $transaksiUser->sum('berat_kg');
            $data['total_setoran_count'] = $transaksiUser->count();
        }
        return view('dashboard', compact('data'));
    }
}