<x-public-layout>

    <section class="relative bg-green-700 py-20 text-white shadow-lg">
        {{-- Lapisan background dengan gambar logo --}}
        <div class="absolute inset-0 bg-cover bg-center opacity-30" style="background-image: url('{{ asset('images/Logo BSU Teratai Pampang.png') }}'); background-blend-mode: multiply;"></div>
        {{-- Konten Hero --}}
        <div class="relative mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                Selamat Datang di Bank Sampah Umum Teratai Pampang
            </h1>
            <p class="mx-auto mt-6 max-w-3xl text-xl text-green-100">
                Ubah sampah Anda menjadi berkah. Bersama kita jaga lingkungan dan tingkatkan kesejahteraan.
            </p>
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}" class="rounded-md bg-white px-8 py-3 text-base font-medium text-green-700 shadow-md hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-700">
                    Daftar Jadi Anggota
                </a>
                <a href="#cara-kerja" class="rounded-md bg-green-500 px-8 py-3 text-base font-medium text-white shadow-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-700">
                    Pelajari Caranya
                </a>
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-center text-3xl font-bold leading-tight text-gray-900">
                Pencapaian Kami Sejauh Ini
            </h2>
            <div class="mt-10 grid grid-cols-1 gap-8 text-center sm:grid-cols-3">
                <div class="rounded-lg bg-white p-6 shadow">
                    <dt class="text-4xl font-extrabold text-green-600">{{ $statistik['total_anggota'] }}</dt>
                    <dd class="mt-2 text-base font-medium text-gray-500">Anggota Terdaftar</dd>
                </div>
                <div class="rounded-lg bg-white p-6 shadow">
                    <dt class="text-4xl font-extrabold text-green-600">{{ $statistik['total_sampah_kg'] }} Kg</dt>
                    <dd class="mt-2 text-base font-medium text-gray-500">Total Sampah Terkelola</dd>
                </div>
                <div class="rounded-lg bg-white p-6 shadow">
                    <dt class="text-4xl font-extrabold text-green-600">Rp {{ $statistik['estimasi_nilai_rupiah'] }}</dt>
                    <dd class="mt-2 text-base font-medium text-gray-500">Estimasi Nilai Ekonomi</dd>
                </div>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="lg:text-center">
                <h2 class="text-base font-semibold uppercase tracking-wide text-green-600">Cara Kerja</h2>
                <p class="mt-2 text-3xl font-extrabold leading-8 tracking-tight text-gray-900 sm:text-4xl">
                    Bagaimana Cara Berpartisipasi?
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Sangat mudah! Ikuti langkah-langkah berikut untuk mulai menabung sampah Anda.
                </p>
            </div>

            <div class="mt-10">
                <dl class="space-y-10 md:grid md:grid-cols-3 md:gap-x-8 md:gap-y-10 md:space-y-0">
                    <div class="relative">
                        <dt>
                            <div class="absolute flex h-12 w-12 items-center justify-center rounded-md bg-green-600 text-white">
                                <span class="text-xl font-bold">1</span>
                            </div>
                            <p class="ml-16 text-lg font-medium leading-6 text-gray-900">Pilahkan Sampah Anda</p>
                        </dt>
                        <dd class="ml-16 mt-2 text-base text-gray-500">
                            Pisahkan sampah anorganik (plastik, kertas, logam) sesuai jenisnya. Pastikan bersih dan kering.
                        </dd>
                    </div>

                    <div class="relative">
                        <dt>
                            <div class="absolute flex h-12 w-12 items-center justify-center rounded-md bg-green-600 text-white">
                                <span class="text-xl font-bold">2</span>
                            </div>
                            <p class="ml-16 text-lg font-medium leading-6 text-gray-900">Daftar & Setor</p>
                        </dt>
                        <dd class="ml-16 mt-2 text-base text-gray-500">
                            Daftarkan diri Anda melalui tombol di atas. Bawa sampah terpilah Anda ke lokasi kami pada jadwal operasional.
                        </dd>
                    </div>

                    <div class="relative">
                        <dt>
                            <div class="absolute flex h-12 w-12 items-center justify-center rounded-md bg-green-600 text-white">
                                <span class="text-xl font-bold">3</span>
                            </div>
                            <p class="ml-16 text-lg font-medium leading-6 text-gray-900">Timbang & Dapatkan Hasil</p>
                        </dt>
                        <dd class="ml-16 mt-2 text-base text-gray-500">
                            Petugas kami akan menimbang sampah Anda. Nilai rupiah akan dicatat di akun Anda dan bisa ditarik nanti.
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

     <section class="bg-gray-50 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-center text-3xl font-bold leading-tight text-gray-900">
                Berita & Kegiatan Terbaru
            </h2>
            <div class="mt-10 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($berita as $item)
                    <div class="flex flex-col overflow-hidden rounded-lg bg-white shadow-lg">
                        <div class="flex-shrink-0">
                            <img class="h-48 w-full object-cover" src="{{ $item['gambar'] }}" alt="{{ $item['judul'] }}">
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-green-600">
                                    <time datetime="{{-- format date properly --}}">{{ $item['tanggal'] }}</time>
                                </p>
                                <a href="#" class="mt-2 block">
                                    <p class="text-xl font-semibold text-gray-900">{{ $item['judul'] }}</p>
                                    <p class="mt-3 text-base text-gray-500">{{ $item['ringkasan'] }}</p>
                                </a>
                            </div>
                            <div class="mt-6 flex items-center">
                                <div class="ml-3">
                                    <a href="#" class="text-sm font-medium text-green-700 hover:text-green-800">Baca Selengkapnya &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-3 text-center text-gray-500">Belum ada berita terbaru.</p>
                @endforelse
            </div>
        </div>
    </section>

     <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-center text-3xl font-bold leading-tight text-gray-900">
                Grafik Sampah Masuk (Kg)
            </h2>
            <div class="mt-10 rounded-lg bg-white p-6 shadow">
                <div>
                    <canvas id="grafikSampahMasuk" 
                            style="width: 100%; height: 300px;"
                            data-labels="{{ json_encode($dataGrafik['labels'] ?? []) }}"
                            data-values="{{ json_encode($dataGrafik['beratMasuk'] ?? []) }}">
                    </canvas>
                </div>
            </div>
        </div>
    </section>
    </x-public-layout>