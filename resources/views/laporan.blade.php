<x-admin.admin-layout>
    <x-slot:header>    
        <h1 class="text-3xl font-bold text-black">Data Laporan</h1>
    </x-slot:header>
    <div class="flex flex-col flex-1 h-fit bg-egg my-shadow p-4 rounded-md gap-4">
        <form 
            method="GET"
            action="{{ route('laporan') }}" 
            class="flex gap-2 flex-col-reverse md:flex-row items-center justify-end">
            <div class="w-full md:w-90 ">
                <input 
                    type="text" 
                    id="search"
                    placeholder="Cari nama atau nomor HP Pelapor"
                    name="search" 
                    class=" p-2 rounded-md border bg-primary/50 text-white w-full"
                    value="{{ request('search') }}"
                >
            </div>
            <div class="w-full md:w-fit flex justify-end items-center gap-1 sm:gap-2" >

                <select class=" p-2 rounded-md border bg-primary text-white " name="status" onchange="this.form.submit()">
                    <option value="">
                        Semua Status
                    </option>
                    <option value="diproses" @selected(request('status') == 'diproses')>
                        Diproses
                    </option>
                    <option value="selesai" @selected(request('status') == 'selesai')>
                        Selesai
                    </option>
                </select>    
            </div>
        </form>
        <div>
            @if($data_laporan->isEmpty())
                @if(request()->hasAny(['search', 'status']))
                        <div class="flex flex-col gap-4 justify-center items-center w-full bg-white/50 rounded-xl p-8 text-center">
                        <i class="fa-solid fa-magnifying-glass text-5xl text-black/30"></i>
                        <h3 class="text-xl font-semibold">
                            Tidak Ada Hasil
                        </h3>
                        <p class="text-black/50">
                            Tidak ditemukan aduan yang sesuai dengan filter.
                        </p>
                        <a
                            href="{{ route('laporan') }}"
                            class="bg-primary text-white px-4 py-2 rounded-lg"
                        >
                            Reset Filter
                        </a>
                    </div>
                @else
                    <div class="flex flex-col gap-4 justify-center items-center w-full bg-white/50 rounded-xl p-8 text-center">
                        <h3 class="text-xl font-semibold text-black">
                            Belum Ada Laporan
                        </h3>
                    </div>
                @endif
            @else
            <table class=" bg-white/50 my-table">
                <thead>
                    <tr>
                        <th>Pelapor</th>
                        <th>
                            No. Telp
                        </th>
                        <th>Lokasi</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                @foreach ($data_laporan as $laporan)            
                <tr>
                    <td data-label="nama"><a class="text-primary hover:underline line-clamp-1" href="{{ route('detail-laporan', $laporan) }}" >{{ Str::limit($laporan['nama'], 40) }}</a></td>
                    <td data-label="No. Telp">{{ $laporan->no_hp }}</td>
                    <td data-label="Lokasi">{{ Str::limit($laporan['lokasi'], 50) }}</td>
                    <td data-label="Waktu">{{ $laporan->created_at->translatedFormat('d F Y') }}</td>
                    <td data-label="Status">
                        <div class="flex items-center justify-end md:justify-start gap-2">
                            <div  class="w-3 h-3 rounded-full {{ match($laporan->status) {
                                'selesai' => 'bg-selesai',
                                'diproses' => 'bg-diproses',
                            } }}"></div>
                            <span>{{ ucfirst($laporan['status']) }}</span>
                        </div>
                    </td>
                    <td data-label="Aksi">
                        <div class="flex items-center gap-2 justify-end md:justify-start">
                            <form
                                action="{{ route('laporan.destroy', $laporan) }}"
                                method="POST"
                                class="delete-form"
                            >
                                @csrf
                                @method('DELETE')
                                <button 
                                    class="bg-ditolak flex w-7  h-7 rounded text-white justify-center items-center cursor-pointer" 
                                    type="submit"
                                >
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach

               
            </table>
            @endif
        </div>
        <div class="w-full flex justify-center">        
            <x-pagination :data="$data_laporan"/>        
        </div>
    </div>
    @push('scripts')
        @vite('resources/js/live-search.js')
        @vite('resources/js/delete-confirm-modal.js')
    @endpush
</x-admin.admin-layout>

