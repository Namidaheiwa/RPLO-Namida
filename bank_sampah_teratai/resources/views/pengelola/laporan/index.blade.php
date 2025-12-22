<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Laporan Transaksi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-200 bg-green-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white">Filter Laporan</h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('pengelola.laporan.index') }}" method="GET">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:items-end">
                            <div>
                                <x-input-label for="tanggal_mulai" value="Tanggal Mulai" />
                                <x-text-input id="tanggal_mulai" name="tanggal_mulai" type="date" class="mt-1 block w-full" :value="$tanggalMulai" required />
                            </div>
                            <div>
                                <x-input-label for="tanggal_selesai" value="Tanggal Selesai" />
                                <x-text-input id="tanggal_selesai" name="tanggal_selesai" type="date" class="mt-1 block w-full" :value="$tanggalSelesai" required />
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="submit" class="flex-grow rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 sm:flex-grow-0">
                                    Tampilkan
                                </button>
                                <a href="{{ route('pengelola.laporan.export', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai]) }}" class="flex-grow rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:flex-grow-0">
                                    Ekspor ke Spreadsheet (CSV)
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="mb-6 grid grid-cols-1 gap-6 sm:grid-cols-3">
                <div class="overflow-hidden rounded-lg bg-white p-5 shadow">
                    <dt class="truncate text-sm font-medium text-gray-500">Total Setoran</dt>
                    <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($summary['total_setoran']) }}</dd>
                </div>
                <div class="overflow-hidden rounded-lg bg-white p-5 shadow">
                    <dt class="truncate text-sm font-medium text-gray-500">Total Berat (Kg)</dt>
                    <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($summary['total_berat'], 2) }} <span class="text-xl">Kg</span></dd>
                </div>
                <div class="overflow-hidden rounded-lg bg-white p-5 shadow border-l-4 border-green-500">
                    <dt class="truncate text-sm font-medium text-gray-500">Total Rupiah</dt>
                    <dd class="mt-1 text-3xl font-semibold tracking-tight text-green-600">Rp {{ number_format($summary['total_rupiah']) }}</dd>
                </div>
            </div>

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-200 bg-green-600 px-6 py-4">
                     <h3 class="text-lg font-semibold text-white">Detail Transaksi Periode {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }}</h3>
                 </div>

                <div class="p-6 pb-0">
                    @include('partials.notifications')
                </div>

                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Tanggal</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Anggota</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Jenis Sampah</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Berat (Kg)</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Total Harga (Rp)</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Dicatat Oleh</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse($transaksis as $transaksi)
                                    <tr>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ $transaksi->tanggal_setor->format('d M Y, H:i') }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ $transaksi->user->name ?? 'N/A' }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ $transaksi->jenisSampah->nama_sampah ?? 'N/A' }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ $transaksi->berat_kg }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-gray-500">{{ number_format($transaksi->total_harga) }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ $transaksi->pengelola->name ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="whitespace-nowrap px-6 py-4 text-center text-sm text-gray-500">Tidak ada data transaksi pada periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>