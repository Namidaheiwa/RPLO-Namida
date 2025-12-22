<?php
namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->endOfMonth()->toDateString());
        $transaksisQuery = Transaksi::with(['user', 'jenisSampah', 'pengelola'])->whereBetween('tanggal_setor', [$tanggalMulai . " 00:00:00", $tanggalSelesai . " 23:59:59"]);
        $transaksis = $transaksisQuery->latest()->get();
        $summary = ['total_setoran' => $transaksis->count(), 'total_berat' => $transaksis->sum('berat_kg'), 'total_rupiah' => $transaksis->sum('total_harga')];
        return view('pengelola.laporan.index', compact('transaksis', 'summary', 'tanggalMulai', 'tanggalSelesai'));
    }

    public function export(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->endOfMonth()->toDateString());
        $fileName = 'Laporan_Bank_Sampah_' . $tanggalMulai . '_sd_' . $tanggalSelesai . '.csv';
        $transaksis = Transaksi::with(['user', 'jenisSampah', 'pengelola'])
                            ->whereBetween('tanggal_setor', [$tanggalMulai . " 00:00:00", $tanggalSelesai . " 23:59:59"])
                            ->latest()
                            ->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        return response()->stream(function() use ($transaksis) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Tanggal', 'Anggota', 'Jenis Sampah', 'Berat (Kg)', 'Total Harga (Rp)', 'Dicatat Oleh',
            ]);
            foreach ($transaksis as $transaksi) {
                fputcsv($handle, [
                    $transaksi->tanggal_setor->format('d-m-Y H:i'),
                    $transaksi->user->name ?? 'N/A',
                    $transaksi->jenisSampah->nama_sampah ?? 'N/A',
                    $transaksi->berat_kg,
                    $transaksi->total_harga,
                    $transaksi->pengelola->name ?? 'N/A',
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }
}