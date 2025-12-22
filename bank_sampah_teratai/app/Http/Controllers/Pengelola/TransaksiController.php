<?php
namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\JenisSampah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index() { $transaksis = Transaksi::with(['user', 'jenisSampah', 'pengelola'])->latest()->paginate(10); return view('pengelola.transaksi.index', compact('transaksis')); }
    public function create() { $anggota = User::where('role', 'anggota')->orderBy('name')->get(); $jenisSampah = JenisSampah::orderBy('nama_sampah')->get(); return view('pengelola.transaksi.create', compact('anggota', 'jenisSampah')); }
    public function store(Request $request)
    {
        $request->validate(['user_id' => 'required|exists:users,id', 'jenis_sampah_id' => 'required|exists:jenis_sampahs,id', 'berat_kg' => 'required|numeric|min:0.01']);
        $jenisSampah = JenisSampah::find($request->jenis_sampah_id);
        $totalHarga = $jenisSampah->harga_per_kg * $request->berat_kg;
        Transaksi::create(['user_id' => $request->user_id, 'jenis_sampah_id' => $request->jenis_sampah_id, 'berat_kg' => $request->berat_kg, 'total_harga' => $totalHarga, 'tanggal_setor' => now(), 'pengelola_id' => Auth::id()]);
        return redirect()->route('pengelola.transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
    }
    public function show(Transaksi $transaksi) { return redirect()->route('pengelola.transaksi.edit', $transaksi); }
    public function edit(Transaksi $transaksi) { $anggota = User::where('role', 'anggota')->orderBy('name')->get(); $jenisSampah = JenisSampah::orderBy('nama_sampah')->get(); return view('pengelola.transaksi.edit', compact('transaksi', 'anggota', 'jenisSampah')); }
    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate(['user_id' => 'required|exists:users,id', 'jenis_sampah_id' => 'required|exists:jenis_sampahs,id', 'berat_kg' => 'required|numeric|min:0.01', 'tanggal_setor' => 'required|date']);
        $jenisSampah = JenisSampah::find($request->jenis_sampah_id);
        $totalHarga = $jenisSampah->harga_per_kg * $request->berat_kg;
        $transaksi->update(['user_id' => $request->user_id, 'jenis_sampah_id' => $request->jenis_sampah_id, 'berat_kg' => $request->berat_kg, 'total_harga' => $totalHarga, 'tanggal_setor' => $request->tanggal_setor]);
        return redirect()->route('pengelola.transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }
    public function destroy(Transaksi $transaksi) { $transaksi->delete(); return redirect()->route('pengelola.transaksi.index')->with('success', 'Transaksi berhasil dihapus.'); }
}