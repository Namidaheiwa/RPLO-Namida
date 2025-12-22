<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h4 class="text-2xl font-bold">Selamat Datang, {{ Auth::user()->name }}!</h4>
                    <p class="mt-1 text-gray-600">Berikut adalah ringkasan aktivitas Anda:</p>
                </div>
            </div>

            {{-- =============================================== --}}
            {{-- DASHBOARD ADMIN (Versi Tailwind) --}}
            {{-- =============================================== --}}
            @if(Auth::user()->role == 'admin')
                <div>
                    <h3 class="mb-4 text-lg font-semibold text-gray-700">Ringkasan Sistem</h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="overflow-hidden rounded-lg bg-white p-5 shadow">
                            <dt class="truncate text-sm font-medium text-gray-500">Total Admin</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-red-600">{{ $data['total_admin'] }}</dd>
                        </div>
                        <div class="overflow-hidden rounded-lg bg-white p-5 shadow">
                            <dt class="truncate text-sm font-medium text-gray-500">Total Pengelola</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-yellow-600">{{ $data['total_pengelola'] }}</dd>
                        </div>
                        <div class="overflow-hidden rounded-lg bg-white p-5 shadow">
                            <dt class="truncate text-sm font-medium text-gray-500">Total Anggota</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-green-600">{{ $data['total_anggota'] }}</dd>
                        </div>
                        <div class="overflow-hidden rounded-lg bg-white p-5 shadow">
                            <dt class="truncate text-sm font-medium text-gray-500">Jenis Sampah</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-blue-600">{{ $data['total_jenis_sampah'] }}</dd>
                        </div>
                    </div>

                    <h3 class="mb-4 mt-8 text-lg font-semibold text-gray-700">Akses Cepat</h3>
                    <div class="flex gap-4">
                        <a href="{{ route('admin.users.index') }}" class="rounded-lg bg-green-600 px-5 py-3 text-base font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            Manajemen Pengguna
                        </a>
                        <a href="{{ route('admin.jenis-sampah.index') }}" class="rounded-lg bg-gray-600 px-5 py-3 text-base font-medium text-white shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Manajemen Jenis Sampah
                        </a>
                    </div>
                </div>
            @endif

            {{-- =============================================== --}}
            {{-- DASHBOARD PENGELOLA (Versi Tailwind) --}}
            {{-- =============================================== --}}
            @if(Auth::user()->role == 'pengelola')
                <div>
                    <h3 class="mb-4 text-lg font-semibold text-gray-700">Ringkasan Hari Ini ({{ \Carbon\Carbon::today()->format('d M Y') }})</h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                        <div class="overflow-hidden rounded-lg bg-white p-5 shadow">
                            <dt class="truncate text-sm font-medium text-gray-500">Total Setoran Hari Ini</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($data['setoran_hari_ini']) }}</dd>
                        </div>
                        <div class="overflow-hidden rounded-lg bg-white p-5 shadow">
                            <dt class="truncate text-sm font-medium text-gray-500">Total Berat Hari Ini</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($data['berat_hari_ini'], 2) }} <span class="text-xl">Kg</span></dd>
                        </div>
                        <div class="overflow-hidden rounded-lg bg-white p-5 shadow border-l-4 border-green-500">
                            <dt class="truncate text-sm font-medium text-gray-500">Total Rupiah Hari Ini</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-green-600">Rp {{ number_format($data['rupiah_hari_ini']) }}</dd>
                        </div>
                    </div>

                    <h3 class="mb-4 mt-8 text-lg font-semibold text-gray-700">Akses Cepat</h3>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('pengelola.transaksi.create') }}" class="rounded-lg bg-green-600 px-5 py-3 text-base font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            Catat Setoran Baru
                        </a>
                        <a href="{{ route('pengelola.penarikan.create') }}" class="rounded-lg bg-yellow-500 px-5 py-3 text-base font-medium text-white shadow-sm hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                            Catat Penarikan Saldo
                        </a>
                        <a href="{{ route('pengelola.laporan.index') }}" class="rounded-lg bg-blue-600 px-5 py-3 text-base font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Lihat Laporan
                        </a>
                    </div>
                </div>
            @endif

            {{-- =============================================== --}}
            {{-- DASHBOARD ANGGOTA (Versi Tailwind) --}}
            {{-- =============================================== --}}
            @if(Auth::user()->role == 'anggota')
                <div>
                    <h3 class="mb-4 text-lg font-semibold text-gray-700">Ringkasan Akun Anda</h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                        <div class="overflow-hidden rounded-lg bg-white p-5 shadow border-l-4 border-green-500">
                            <dt class="truncate text-sm font-medium text-gray-500">Total Saldo Anda</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-green-600">Rp {{ number_format($data['total_saldo']) }}</dd>
                        </div>
                        <div class="overflow-hidden rounded-lg bg-white p-5 shadow">
                            <dt class="truncate text-sm font-medium text-gray-500">Total Setoran (Berat)</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($data['total_setoran_berat'], 2) }} <span class="text-xl">Kg</span></dd>
                        </div>
                        <div class="overflow-hidden rounded-lg bg-white p-5 shadow">
                            <dt class="truncate text-sm font-medium text-gray-500">Jumlah Setoran (Kali)</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($data['total_setoran_count']) }}</dd>
                        </div>
                    </div>

                    <h3 class="mb-4 mt-8 text-lg font-semibold text-gray-700">Akses Cepat</h3>
                    <div class="flex gap-4">
                        <a href="{{ route('anggota.riwayat.index') }}" class="rounded-lg bg-green-600 px-5 py-3 text-base font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            Lihat Riwayat Saldo Saya
                        </a>
                    </div>

                    <h3 class="mb-4 mt-8 text-lg font-semibold text-gray-700">Panduan Singkat Pemilahan Sampah</h3>
                    <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                        <div class="border-b border-gray-200 bg-green-600 p-4">
                            <h3 class="text-base font-semibold text-white">Tips Agar Setoran Diterima & Bernilai Tinggi</h3>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-700">Pastikan sampah Anda sudah dipilah dengan benar sebelum disetor. Sesuai observasi, sampah yang tidak dipilah harganya akan turun.</p>
                            <ul class="mt-4 list-inside list-decimal space-y-2 text-gray-600">
                                <li>
                                    <strong>Pisahkan Sesuai Jenis</strong><br>
                                    <small>Jangan campur aduk sampah plastik (botol, gelas, kresek), kertas (kardus, HVS, koran), dan logam (kaleng) dalam satu wadah.</small>
                                </li>
                                <li>
                                    <strong>Pastikan Bersih & Kering</strong><br>
                                    <small>Bilas botol/kaleng dari sisa minuman/makanan. Pastikan kertas dan kardus dalam keadaan kering dan tidak berminyak.</small>
                                </li>
                                <li>
                                    <strong>Kemas dengan Rapi</strong><br>
                                    <small>Ikat tumpukan kardus atau masukkan botol-botol ke dalam karung terpisah agar mudah saat proses penimbangan.</small>
                                </li>
                                <li class="font-medium text-red-600">
                                    <strong>Ditolak:</strong> Sampah yang masih kotor, basah, atau tercampur sampah organik (sisa makanan, popok) tidak dapat kami terima.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>