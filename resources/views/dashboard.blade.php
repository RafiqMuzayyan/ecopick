<x-admin.admin-layout>

    <x-slot:header>      
        <h1 class="text-2xl md:text-3xl font-bold text-black">Selamat Datang {{ Auth::user()->nama }}</h1>
    </x-slot:header>

    

    {{-- content --}}
    <div class="flex w-full gap-4">

        <div class="flex flex-1 flex-col gap-4  h-full">
            <x-admin.dashboard.info-dashboard
                :totalLaporan="$totalLaporan"
                :diproses="$diproses"
                :selesai="$selesai"
                :laporanBulanIni="$laporanBulanIni"
            />
            <div class="flex flex-1 flex-col gap-4 h-full">
                <x-admin.dashboard.dashboard-chart
                    :labels="$labels"
                    :values="$values"
                    :totalLaporanSeminggu="$totalLaporanSeminggu"
                />
                <x-admin.dashboard.laporan-hari-ini 
                    class="xl:hidden"
                    :laporanToday="$laporanToday"
                    :laporanHariIni="$laporanHariIni"
                />
                <x-admin.dashboard.laporan-terbaru
                    :laporanTerbaru="$laporanTerbaru"
                />
            </div>
        </div>
        <x-admin.dashboard.laporan-hari-ini 
            class="xl:block hidden"
            :laporanToday="$laporanToday"
            :laporanHariIni="$laporanHariIni"
        />
    </div>
    
    @push('scripts')
        @vite('resources/js/chart.js')
    @endpush

</x-admin.admin-layout>