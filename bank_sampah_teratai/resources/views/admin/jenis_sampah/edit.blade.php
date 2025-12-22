<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Edit Jenis Sampah: {{ $jenisSampah->nama_sampah }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                
                <form action="{{ route('admin.jenis-sampah.update', $jenisSampah->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="border-b border-gray-200 bg-green-600 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white">Formulir Edit Jenis Sampah</h3>
                    </div>

                    <div class="p-6">
                        @include('partials.notifications')

                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <x-input-label for="nama_sampah" value="Nama Sampah" />
                                <x-text-input id="nama_sampah" name="nama_sampah" type="text" class="mt-1 block w-full" :value="old('nama_sampah', $jenisSampah->nama_sampah)" required autofocus />
                                <x-input-error :messages="$errors->get('nama_sampah')" class="mt-2" />
                            </div>
                           
                            <div>
                                <x-input-label for="harga_per_kg" value="Harga per Kg (Rp)" />
                                <x-text-input id="harga_per_kg" name="harga_per_kg" type="number" class="mt-1 block w-full" :value="old('harga_per_kg', $jenisSampah->harga_per_kg)" required />
                                <x-input-error :messages="$errors->get('harga_per_kg')" class="mt-2" />
                            </div>
                           
                            <div>
                                <x-input-label for="deskripsi" value="Deskripsi (Opsional)" />
                                <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">{{ old('deskripsi', $jenisSampah->deskripsi) }}</textarea>
                                <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-4 rounded-b-lg border-t border-gray-200 bg-gray-50 px-6 py-4">
                        <a href="{{ route('admin.jenis-sampah.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">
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