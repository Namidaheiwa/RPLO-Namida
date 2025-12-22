<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Riwayat Saldo Saya
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <div class="mb-6 overflow-hidden bg-white p-5 shadow sm:rounded-lg border-l-4 border-green-500">
                <dt class="truncate text-sm font-medium text-gray-500">Total Saldo Anda Saat Ini</dt>
                <dd class="mt-1 text-3xl font-semibold tracking-tight text-green-600">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</dd>
            </div>

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-200 bg-green-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white">Daftar Transaksi (Setoran & Penarikan)</h3>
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
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Tipe Transaksi</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Keterangan</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Jumlah (Rp)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse($riwayats as $riwayat)
                                    <tr>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ $riwayat->tanggal->format('d M Y, H:i') }}</td>
                                        
                                        @if($riwayat->tipe == 'setoran')
                                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                                <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">Setoran</span>
                                            </td>
                                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                                Setor {{ $riwayat->jenisSampah->nama_sampah ?? 'N/A' }} 
                                                ({{ $riwayat->berat_kg }} kg)
                                            </td>
                                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-green-600">
                                                + Rp {{ number_format($riwayat->jumlah) }}
                                            </td>
                                        @else
                                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                                <span class="inline-flex rounded-full bg-red-100 px-2 text-xs font-semibold leading-5 text-red-800">Penarikan</span>
                                            </td>
                                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                                Tarik Tunai {{ $riwayat->keterangan ? '('.$riwayat->keterangan.')' : ''}}
                                            </td>
                                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-red-600">
                                                - Rp {{ number_format($riwayat->jumlah) }}
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="whitespace-nowrap px-6 py-4 text-center text-sm text-gray-500">Belum ada riwayat transaksi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- @if ($riwayats->hasPages())
                    <div class="border-t border-gray-200 bg-white px-6 py-4">
                        {{ $riwayats->links() }}
                    </div>
                @endif --}}
                
            </div>
        </div>
    </div>
</x-app-layout>