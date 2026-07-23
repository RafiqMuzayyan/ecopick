@props(['laporanToday' => [], 'laporanHariIni' => 0])
<div  {{ $attributes->merge(['class' => 'w-full flex flex-col xl:w-80 h-full']) }}>
    <div class="w-full h-fit flex flex-col bg-egg my-shadow rounded-xl p-4 gap-4">
        <h2 class="font-semibold text-xl text-black">
            Ada {{ $laporanHariIni }} Laporan Hari Ini
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:flex xl:flex-col gap-4">
            @if ($laporanToday->isEmpty())
                <div class="bg-white/50 rounded-xl p-6 text-center">
                    <i class="fa-solid fa-inbox text-4xl text-black/30 mb-3"></i>
                    <h3 class="font-semibold text-lg text-black">
                        Belum Ada Laporan
                    </h3>
                </div>
            @else
                @foreach($laporanToday as $laporan)

                <div class="flex flex-col gap-3 rounded-xl bg-white/50 p-4">
                    <h3 class="font-semibold text-base line-clamp-1">
                        {{ $laporan['nama'] }}
                    </h3>
                    <div class="flex gap-2">
                        <span class="bg-primary text-xs text-white px-3 py-1 rounded-full">
                            {{ $laporan['created_at']->diffForHumans() }}
                        </span>

                        <span class="bg-accent text-xs text-white px-3 py-1 rounded-full">
                            {{ $laporan['status'] }}
                        </span>
                    </div>
                    <p class="text-sm text-black/70 leading-6 line-clamp-2">
                        {{ $laporan['lokasi'] }}
                    </p>
                    <a href="{{ route('detail-laporan', $laporan) }}" class="font-medium text-primary hover:underline">
                        Lihat Detail →
                    </a>    
                </div>
                @endforeach
            @endif
        </div>
    </div>
    
</div>