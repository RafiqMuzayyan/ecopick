@props([
    'totalLaporan',
    'diproses',
    'selesai',
    'laporanBulanIni',
    'laporanHariIni',
])
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="flex flex-col  bg-primary gap-2 p-4 my-shadow rounded-xl  text-white ">
        <h3 class="font-semibold">
            <i class="fa-solid fa-list"></i> 
            Total Laporan
        </h3>
        <p class="font-bold text-5xl">
            {{ $totalLaporan }}
        </p>
    </div>
    <div class="flex flex-col bg-egg my-shadow gap-2 p-4 rounded-xl  text-black ">
        <h3 class="font-semibold">
            <i class="fa-solid fa-clock"></i> 
            Diproses
        </h3>
        <p class="font-bold text-5xl">
            {{ $diproses }}
        </p>
    </div>
    <div class="flex flex-col bg-egg my-shadow gap-2 p-4 rounded-xl  text-black ">
        <h3 class="font-semibold">
            <i class="fa-solid fa-check"></i> 
            Selesai
        </h3>
        <p class="font-bold text-5xl">
            {{ $selesai }}
        </p>
    </div>
    <div class="flex flex-col bg-egg my-shadow gap-2 p-4 rounded-xl  text-black ">
        <h3 class="font-semibold">
            <i class="fa-solid fa-calendar"></i> 
            Laporan Bulan Ini
        </h3>
        <p class="font-bold text-5xl">
            {{ $laporanBulanIni }}
        </p>
    </div>
</div>