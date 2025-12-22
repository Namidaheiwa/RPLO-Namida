<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Edit Transaksi Setoran
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                
                <form action="{{ route('pengelola.transaksi.update', $transaksi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="border-b border-gray-200 bg-green-600 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white">Formulir Edit Setoran</h3>
                    </div>

                    <div class="p-6">
                        @include('partials.notifications')

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <x-input-label for="user_id" value="Anggota Penyetor" />
                                <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                                    <option value="">Pilih Anggota</option>
                                    @foreach($anggota as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $transaksi->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                            </div>
                           
                            <div>
                                <x-input-label for="jenis_sampah_id" value="Jenis Sampah" />
                                <select id="jenis_sampah_id" name="jenis_sampah_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                                    <option value="">Pilih Jenis Sampah</option>
                                    @foreach($jenisSampah as $sampah)
                                        <option value="{{ $sampah->id }}" {{ old('jenis_sampah_id', $transaksi->jenis_sampah_id) == $sampah->id ? 'selected' : '' }}>
                                            {{ $sampah->nama_sampah }} (Rp {{ number_format($sampah->harga_per_kg) }}/kg)
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('jenis_sampah_id')" class="mt-2" />
                            </div>
                           
                            <div>
                                <x-input-label for="berat_kg" value="Berat (Kg)" />
                                <x-text-input id="berat_kg" name="berat_kg" type="number" step="0.01" class="mt-1 block w-full" :value="old('berat_kg', $transaksi->berat_kg)" required />
                                <x-input-error :messages="$errors->get('berat_kg')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="tanggal_setor" value="Tanggal Setor" />
                                <x-text-input id="tanggal_setor" name="tanggal_setor" type="datetime-local" class="mt-1 block w-full" 
                                              :value="old('tanggal_setor', \Carbon\Carbon::parse($transaksi->tanggal_setor)->format('Y-m-d\TH:i'))" required />
                                <x-input-error :messages="$errors->get('tanggal_setor')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-4 rounded-b-lg border-t border-gray-200 bg-gray-50 px-6 py-4">
                        <a href="{{ route('pengelola.transaksi.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">
                            Batal
                        </a>
                        <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>