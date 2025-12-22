<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSampah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisSampahController extends Controller
{
    public function index() { $jenisSampahs = JenisSampah::paginate(10); return view('admin.jenis_sampah.index', compact('jenisSampahs')); }
    public function create() { return view('admin.jenis_sampah.create'); }
    public function store(Request $request)
    {
        $request->validate(['nama_sampah' => ['required', 'string', 'max:255', 'unique:jenis_sampahs'], 'harga_per_kg' => ['required', 'integer', 'min:0'], 'deskripsi' => ['nullable', 'string']]);
        JenisSampah::create($request->all());
        return redirect()->route('admin.jenis-sampah.index')->with('success', 'Jenis sampah baru berhasil ditambahkan.');
    }
    public function show(JenisSampah $jenisSampah) { return redirect()->route('admin.jenis-sampah.edit', $jenisSampah); }
    public function edit(JenisSampah $jenisSampah) { return view('admin.jenis_sampah.edit', compact('jenisSampah')); }
    public function update(Request $request, JenisSampah $jenisSampah)
    {
        $request->validate(['nama_sampah' => ['required', 'string', 'max:255', Rule::unique('jenis_sampahs')->ignore($jenisSampah->id)], 'harga_per_kg' => ['required', 'integer', 'min:0'], 'deskripsi' => ['nullable', 'string']]);
        $jenisSampah->update($request->all());
        return redirect()->route('admin.jenis-sampah.index')->with('success', 'Data jenis sampah berhasil diperbarui.');
    }
    public function destroy(JenisSampah $jenisSampah)
    {
        if ($jenisSampah->transaksis()->count() > 0) { return redirect()->route('admin.jenis-sampah.index')->with('error', 'Gagal menghapus! Jenis sampah ini sudah memiliki riwayat transaksi.'); }
        $jenisSampah->delete();
        return redirect()->route('admin.jenis-sampah.index')->with('success', 'Jenis sampah berhasil dihapus.');
    }
}