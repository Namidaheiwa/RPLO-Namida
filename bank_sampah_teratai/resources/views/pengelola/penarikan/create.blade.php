<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Catat Penarikan Saldo Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                
                <form action="{{ route('pengelola.penarikan.store') }}" method="POST">
                    @csrf
                    <div class="border-b border-gray-200 bg-green-600 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white">Formulir Penarikan Saldo</h3>
                    </div>

                    <div class="p-6">
                        @include('partials.notifications')

                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <x-input-label for="user_id" value="Anggota" />
                                <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                                    <option value="">Pilih Anggota...</option>
                                    @forelse($anggotaDenganSaldo as $anggota)
                                        <option value="{{ $anggota->id }}" {{ old('user_id') == $anggota->id ? 'selected' : '' }}>
                                            {{ $anggota->name }} (Saldo: Rp {{ number_format($anggota->saldo_bersih) }})
                                        </option>
                                    @empty
                                        <option value="" disabled>Tidak ada anggota dengan saldo yang tersedia.</option>
                                    @endforelse
                                </select>
                                <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                            </div>
                           
                            <div>
                                <x-input-label for="jumlah_penarikan" value="Jumlah Penarikan (Rp)" />
                                <x-text-input id="jumlah_penarikan" name="jumlah_penarikan" type="number" class="mt-1 block w-full" :value="old('jumlah_penarikan')" min="1" required />
                                <x-input-error :messages="$errors->get('jumlah_penarikan')" class="mt-2" />
                            </div>
                           
                            <div>
                                <x-input-label for="keterangan" value="Keterangan (Opsional)" />
                                <textarea id="keterangan" name="keterangan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">{{ old('keterangan') }}</textarea>
                                <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-4 rounded-b-lg border-t border-gray-200 bg-gray-50 px-6 py-4">
                        <a href="{{ route('pengelola.penarikan.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">
                            Batal
                        </a>
                        <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            Simpan Penarikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>