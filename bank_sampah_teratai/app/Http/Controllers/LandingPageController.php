<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; //

class LandingPageController extends Controller
{
    public function index()
    {
        $berita = [
            ['id' => 1, 'judul' => 'Program Daur Ulang Plastik Baru Diluncurkan!', 'ringkasan' => 'Bank Sampah Teratai Pampang bekerja sama dengan komunitas lokal untuk meningkatkan daur ulang botol plastik.', 'tanggal' => '25 Okt 2025', 'gambar' => 'https://chandra-asri.com/_next/image?url=https%3A%2F%2Fcomsite-s3.s3.ap-southeast-3.amazonaws.com%2F1247%2Fpengolahan-sampah-plastik.webp&w=3840&q=75'],
            ['id' => 2, 'judul' => 'Edukasi Pemilahan Sampah di Sekolah Dasar', 'ringkasan' => 'Tim kami mengunjungi SDN Pampang 1 untuk mengajarkan pentingnya memilah sampah sejak dini.', 'tanggal' => '15 Okt 2025', 'gambar' => 'http://suarasurabaya.net/wp-content/uploads/2022/11/SD-Muhammadiyah-2-Sidoarjo.jpeg.webp'],
            ['id' => 3, 'judul' => 'Grafik Penyetoran Sampah Naik 15% Bulan Ini', 'ringkasan' => 'Terima kasih atas partisipasi aktif warga! Volume sampah yang terkumpul terus meningkat.', 'tanggal' => '01 Okt 2025', 'gambar' => 'http://indonesiaasri.com/wp-content/uploads/2024/12/Data-Sampah-di-Indonesia-Berdasarkan-Komposisi-Sampah-1024x486.webp'],
        ];

        $statistik = [
            'total_anggota' => User::where('role', 'anggota')->count(), 
            'total_sampah_kg' => number_format(Transaksi::sum('berat_kg'), 1), 
            'estimasi_nilai_rupiah' => number_format(Transaksi::sum('total_harga')), 
        ];
        $startDate = Carbon::now()->subMonths(11)->startOfMonth();
        
        $transaksiData = Transaksi::select(
                DB::raw('SUM(berat_kg) as total_berat'),
                DB::raw("DATE_FORMAT(tanggal_setor, '%Y-%m') as month_year")
            )
            ->where('tanggal_setor', '>=', $startDate)
            ->groupBy('month_year')
            ->orderBy('month_year', 'asc')
            ->pluck('total_berat', 'month_year') 
            ->all(); 

        $labels = [];
        $beratMasuk = [];

        for ($i = 11; $i >= 0; $i--) {
            $currentMonth = Carbon::now()->subMonths($i);
            
            $monthKey = $currentMonth->format('Y-m');
            
            $labels[] = $currentMonth->isoFormat('MMM YYYY');
            
            if (isset($transaksiData[$monthKey])) {
                $beratMasuk[] = (float) $transaksiData[$monthKey];
            } else {
                $beratMasuk[] = 0;
            }
        }

        $dataGrafik = [
            'labels' => $labels,
            'beratMasuk' => $beratMasuk,
        ];
        return view('landing', compact('berita', 'statistik', 'dataGrafik'));
    }
}