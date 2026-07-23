<section id="Adukan">
    
    <div class="gap-3 flex flex-col items-center justify-center">
        <h1 class="text-2xl md:text-4xl font-semibold text-black">
            Formulir Pelaporan Sampah
        </h1>
        <div class=" w-70 h-0.5 bg-primary rounded-full"></div>
    </div>
    <div class="grid gap-10  lg:grid-cols-2 w-full items-center mt-5 lg:mt-30">
        <div id="form" class="order-2 lg:order-1">
                <form 
                    action="{{ route('upload') }}" 
                    method="POST" 
                    enctype="multipart/form-data" 
                    class="flex flex-col gap-6"
                >
                @csrf

                    <!-- Header -->
                    <div>
                        <h2 class="text-2xl font-semibold text-black">
                            Laporkan Sampah
                        </h2>

                        <p class="text-gray-500 mt-2 text-sm">
                            Isi formulir berikut agar tim EcoPick dapat segera menindaklanjuti laporan Anda.
                        </p>
                    </div>

                    <div class="w-full h-0.5 bg-primary rounded-full"></div>

                    <!-- Nama -->
                    <div class="flex flex-col gap-2">
                        <label class="font-medium text-gray-700">
                            Nama Pelapor
                        </label>

                        <input
                            type="text"
                            placeholder="Masukkan nama Anda"
                            class="rounded-xl border border-gray-200 px-4 py-3 outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition"
                            name="nama"
                            value="{{ old('nama') }}"
                            required
                        >
                            @error('nama')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                    </div>

                    <!-- No HP -->
                    <div class="flex flex-col gap-2">
                        <label class="font-medium text-gray-700">
                            Nomor WhatsApp
                        </label>

                        <input
                            type="tel"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                            class="rounded-xl border border-gray-200 px-4 py-3 outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition"
                            placeholder="08xxxxxxxxxx"
                            required
                        >
                        @error('no_hp')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Lokasi -->
                    <div class="flex flex-col gap-2">
                        <label class="font-medium text-gray-700">
                            Lokasi Sampah
                        </label>

                        <input
                            type="text"
                            name="lokasi"
                            id="lokasi"
                            value="{{ old('lokasi') }}"
                            placeholder="Klik lokasi pada peta atau masukkan alamat"
                            class="rounded-xl border border-gray-200 px-4 py-3 outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition"
                            required
                        >
                        @error('lokasi')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <div
                            id="map"
                            class="w-full h-70 md:h-80 bg-egg rounded-xl overflow-hidden mb-4"
                        ></div>

                        <input
                            type="hidden"
                            id="latitude"
                            name="latitude"
                            value="{{ old('latitude') }}"
                        >

                        <input
                            type="hidden"
                            id="longitude"
                            name="longitude"
                            value="{{ old('longitude') }}"
                        >
                    </div>

                    <!-- Deskripsi -->
                    <div class="flex flex-col gap-2">
                        <label class="font-medium text-gray-700">
                            Deskripsi
                        </label>

                        <textarea
                            rows="5"
                            name="deskripsi"
                            placeholder="Berikan informasi tambahan mengenai lokasi atau kondisi sampah..."
                            class="rounded-xl border border-gray-200 px-4 py-3 outline-none resize-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Upload -->
                    <div class="flex flex-col gap-2">

                        <label class="font-medium text-gray-700">
                            Foto Sampah
                        </label>

                        <label
                            for="foto"
                            class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center cursor-pointer hover:border-primary hover:bg-primary/5 transition">

                            <div id="upload-content" class="flex flex-col gap-2 items-center">

                                <i class="fa-solid fa-cloud-arrow-up text-4xl text-primary"></i>

                                <p class="font-medium">
                                    Klik untuk mengunggah foto
                                </p>

                                <span class="text-sm text-gray-500">
                                    JPG, PNG (Maks. 5MB)
                                </span>

                            </div>


                            <img 
                                id="preview"
                                class="hidden w-full h-60 object-cover rounded-xl"
                            >

                            <input
                                id="foto"
                                type="file"
                                name="foto"
                                accept="image/png,image/jpeg"
                                required
                                class="absolute opacity-0 w-px h-px"
                                value="{{ old('foto') }}"
                                
                            />

                        </label>
                        @error('foto')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Button -->

                    <button
                        class="bg-primary text-white font-semibold py-4 rounded-xl hover:scale-[1.02] hover:shadow-lg transition cursor-pointer"
                        type="submit"
                    >

                        Kirim Laporan

                    </button>

                </form>
        </div>
        <div id="tooltip" class="flex justify-center py-10 order-1 lg:order-2">
            <div class="flex flex-col max-w-130 gap-2 px-8 py-10 bg-white my-shadow rounded-2xl border border-gray-100">
                
                <div class="text-center">
                    <h2 class="font-semibold text-black text-2xl">
                        Cara Menggunakan <span class="text-primary">EcoPick</span>
                    </h2>
                    <p class="text-gray-500 mt-2 text-sm">
                        Ikuti langkah mudah untuk melaporkan sampah di sekitar Anda
                    </p>
                </div>

                <div class="w-full h-0.5 bg-primary rounded-full"></div>

                <div class="flex flex-col gap-2 mt-3">

                    <!-- Step 1 -->
                    <div class="flex gap-4 items-center p-3 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-11 min-h-11 bg-primary rounded-full text-white flex items-center justify-center font-bold shadow-md">
                            1
                        </div>
                        <div>
                            <h3 class="font-semibold text-black">
                                Laporkan Sampah
                            </h3>
                            <p class="text-gray-600 text-sm">
                                Isi formulir laporan dengan informasi sampah yang ingin dijemput.
                            </p>
                        </div>
                    </div>


                    <!-- Step 2 -->
                    <div class="flex gap-4 items-center p-3 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-11 min-h-11 bg-primary rounded-full text-white flex items-center justify-center font-bold shadow-md">
                            2
                        </div>
                        <div>
                            <h3 class="font-semibold text-black">
                                Proses Verifikasi
                            </h3>
                            <p class="text-gray-600 text-sm">
                                Tim EcoPick akan memeriksa laporan dan melakukan konfirmasi.
                            </p>
                        </div>
                    </div>
                    <!-- Step 3 -->
                    <div class="flex gap-4 items-center p-3 rounded-xl hover:bg-gray-50 transition">
                        <div class="min-w-11 min-h-11 bg-primary rounded-full text-white flex items-center justify-center font-bold shadow-md">
                            3
                        </div>
                        <div>
                            <h3 class="font-semibold text-black">
                                Penjemputan Sampah
                            </h3>
                            <p class="text-gray-600 text-sm">
                                Tim EcoPick akan datang dan mengambil sampah yang telah dilaporkan.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>  
    </div>
</section>
@if ($errors->any())
<script>
    window.addEventListener('load', function () {
        document.getElementById('Adukan').scrollIntoView({
            behavior: 'smooth'
        });
    });
</script>
@endif