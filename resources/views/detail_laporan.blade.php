<x-admin.admin-layout>
    <div class="flex flex-col flex-1 px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <div class="flex flex-1 flex-col gap-4">
                <div    
                    id="map" 
                    data-lat="{{ $laporan->latitude }}"
                    data-lng="{{ $laporan->longitude }}" 
                    class="w-full h-70 md:h-85 bg-egg rounded-xl overflow-hidden"
                >
                </div>
                <div class="pb-2 border-b border-black/10">
                    <p class="text-base leading-7 text-black/80 max-w-4xl">
                        {{ $laporan['deskripsi'] }}
                    </p>
                </div>
                <div class="flex gap-2">
                    @if($laporan->status === 'diproses')
                        <div class="flex gap-2">
                            <form
                                action="{{ route('laporan.status', $laporan) }}"
                                method="POST"
                                class="finish-form"
                            >
                                @csrf
                                @method('PATCH')
                                <input
                                    type="hidden"
                                    name="status"
                                    value="selesai"
                                >
                                <button
                                    class="bg-diproses text-white px-4 py-2 rounded-lg cursor-pointer"
                                    type="submit"
                                >
                                    Selesai
                                </button>
                            </form>
                        </div>
                    @endif
                    <form
                        action="{{ route('laporan.destroy', $laporan) }}"
                        method="POST"
                        class="delete-form"
                    >
                        @csrf
                        @method('DELETE')
                         <button
                            class="bg-red-500 text-white px-4 py-2 rounded-lg cursor-pointer"
                            type="submit"
                        >
                            Hapus
                        </button>
                    </form>      
                </div>
            </div>
            <aside class="w-full lg:w-105 flex flex-col gap-5">
            
                <div class="bg-egg rounded-xl p-5 my-shadow">
                    <h2 class="text-xl font-semibold text-black mb-4">
                        Status Laporan
                    </h2>
                    <div class="flex flex-col gap-3">
                        <div
                            class="flex items-center justify-between bg-white/50 rounded-lg px-4 py-3">

                            <span class="text-sm font-medium">
                                Pelapor
                            </span>

                            <span class="font-semibold text-black">
                                {{ $laporan['nama'] }}
                            </span>
                        </div>
                        <div
                            class="flex items-center justify-between bg-white/50 rounded-lg px-4 py-3">

                            <span class="text-sm font-medium">
                                No. Telp
                            </span>

                            <span class="font-semibold text-black">
                                {{ $laporan['no_hp'] }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between bg-white/50 rounded-lg px-4 py-3">
                            <span class="text-sm font-medium">
                                Tanggal Pengajuan
                            </span>
                            <span class="text-sm font-semibold">
                                {{ $laporan->created_at->format('d M Y') }}
                            </span>
                        </div>
                        <div
                            class="flex items-center justify-between bg-white/50 rounded-lg px-4 py-3">

                            <span class="text-sm font-medium">
                                Status
                            </span>

                            <span class="font-semibold text-primary">
                                {{ ucfirst($laporan['status']) }}
                            </span>
                        </div>
                        <div class="flex flex-col gap-2 bg-white/50 rounded-lg px-4 py-3">
                            <span class="text-sm font-medium">
                                Lokasi :
                            </span>
                            <textarea 
                                class="p-0.5 outline-0" 
                                name="lokasi" 
                                id="lokasi"
                                disabled
                            >{{ $laporan['lokasi'] }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="bg-egg rounded-xl p-5 my-shadow">
                    <h2 class="text-xl font-semibold text-black mb-4">
                        Foto Laporan
                    </h2>

                    <div class="flex flex-col gap-3 bg-black rounded">
                        <img
                            src="{{ asset('storage/' . $laporan->foto) }}"
                            alt="Foto Laporan"
                            class="w-full h-40 object-cover rounded-lg cursor-pointer hover:opacity-90 transition"
                            onclick="previewImage('{{ asset('storage/' . $laporan->foto) }}')"
                        >
                    </div>
                </div>
            </aside>
        </div>
    </div>

@push('scripts')
    @vite('resources/js/detail-map.js')
    @vite('resources/js/popup-bukti.js')
    @vite('resources/js/finish-confirm-modal.js')
    @vite('resources/js/delete-confirm-modal.js')
@endpush
</x-admin.admin-layout>