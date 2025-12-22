<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Riwayat Penarikan Saldo
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="flex items-center justify-between rounded-t-lg border-b border-gray-200 bg-green-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white">Daftar Penarikan Saldo</h3>
                    <a href="{{ route('pengelola.penarikan.create') }}" class="rounded-md bg-white px-4 py-2 text-sm font-medium text-green-600 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                        Catat Penarikan Baru
                    </a>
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
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Jumlah (Rp)</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Keterangan</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Dicatat Oleh</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse($penarikans as $penarikan)
                                    <tr>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ $penarikan->tanggal_penarikan->format('d M Y, H:i') }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ $penarikan->user->name ?? 'N/A' }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-red-600">Rp {{ number_format($penarikan->jumlah_penarikan) }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ $penarikan->keterangan ?? '-' }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ $penarikan->pengelola->name ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="whitespace-nowrap px-6 py-4 text-center text-sm text-gray-500">Belum ada riwayat penarikan saldo.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($penarikans->hasPages())
                    <div class="border-t border-gray-200 bg-white px-6 py-4">
                        {{ $penarikans->links() }}
                    </div>
                @endif
                
            </div>
        </div>
    </div>
</x-app-layout>