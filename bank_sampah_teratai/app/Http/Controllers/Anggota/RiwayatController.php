<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; // Tambahkan ini
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use App\Models\Penarikan;
use Illuminate\Pagination\Paginator; // Tambahkan ini
use Illuminate\Pagination\LengthAwarePaginator; // Tambahkan ini
use Illuminate\Support\Collection; // Tambahkan ini

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // 1. Ambil Input Filter dari Request
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        $tipe      = $request->input('tipe'); // 'all', 'setoran', 'penarikan'

        // 2. Query Data Setoran (Dengan Filter)
        $setorans = collect([]);
        if ($tipe == 'all' || $tipe == 'setoran' || empty($tipe)) {
            $querySetor = Transaksi::where('user_id', $userId)->with('jenisSampah');
            
            if ($startDate) $querySetor->whereDate('tanggal_setor', '>=', $startDate);
            if ($endDate)   $querySetor->whereDate('tanggal_setor', '<=', $endDate);

            $setorans = $querySetor->get()->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'tanggal' => \Carbon\Carbon::parse($item->tanggal_setor), // Fix error format tanggal disini
                    'tipe' => 'setoran',
                    'jenis_sampah' => $item->jenisSampah ? $item->jenisSampah->nama_sampah : 'Sampah Dihapus',
                    'berat_kg' => $item->berat_kg,
                    'keterangan' => null,
                    'jumlah' => $item->total_harga
                ];
            });
        }

        // 3. Query Data Penarikan (Dengan Filter)
        $penarikans = collect([]);
        if ($tipe == 'all' || $tipe == 'penarikan' || empty($tipe)) {
            $queryTarik = Penarikan::where('user_id', $userId);

            if ($startDate) $queryTarik->whereDate('tanggal_penarikan', '>=', $startDate);
            if ($endDate)   $queryTarik->whereDate('tanggal_penarikan', '<=', $endDate);

            $penarikans = $queryTarik->get()->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'tanggal' => \Carbon\Carbon::parse($item->tanggal_penarikan), // Fix error format tanggal disini
                    'tipe' => 'penarikan',
                    'jenis_sampah' => null,
                    'berat_kg' => null,
                    'keterangan' => $item->keterangan, // Asumsi ada kolom keterangan/metode
                    'jumlah' => $item->jumlah_penarikan
                ];
            });
        }

        // 4. Hitung Total Saldo (Tanpa Filter Waktu, agar saldo tetap akurat)
        // Kita hitung ulang dari database mentah agar saldo selalu benar akumulasinya
        $totalSetor = Transaksi::where('user_id', $userId)->sum('total_harga');
        $totalTarik = Penarikan::where('user_id', $userId)->sum('jumlah_penarikan');
        $totalSaldo = $totalSetor - $totalTarik;

        // 5. Gabung dan Sorting
        $mergedData = $setorans->merge($penarikans)->sortByDesc('tanggal');

        // 6. Implementasi Pagination Manual
        $perPage = 10; // Jumlah data per halaman
        $currentPage = Paginator::resolveCurrentPage() ?: 1;
        $currentItems = $mergedData->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $riwayats = new LengthAwarePaginator(
            $currentItems,
            $mergedData->count(),
            $perPage,
            $currentPage,
            ['path' => Paginator::resolveCurrentPath()]
        );

        return view('anggota.riwayat.index', compact('riwayats', 'totalSaldo'));
    }
}