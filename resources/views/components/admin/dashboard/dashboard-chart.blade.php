@props(['labels', 'values', 'totalLaporanSeminggu'])
<div class="w-full  bg-egg my-shadow rounded-xl p-4">
    <div class="flex flex-col gap-2 sm:flex-row justify-between mb-4 items-center">
        <div>
            <h2 class="text-2xl text-black font-semibold ">
                Laporan 7 Hari Terakhir
            </h2>
            <p class="text-sm text-black/50">Statistik jumlah laporan yang diterima selama 7 hari terakhir.</p>
        </div>
        <div class="flex gap-8 w-full sm:w-fit">

            <div class="bg-white/50 py-2 px-6 rounded-xl w-full ">
                <p class="text-sm text-black font-semibold  ">
                    Total Laporan:
                </p>
                <h3 class="text-[18px] text-primary font-semibold">
                    {{ $totalLaporanSeminggu }}
                </h3>
            </div>
        </div>
    </div>

    <div class="h-80  bg-white/50 py-2 px-4 rounded-xl">
        @if(array_sum($values) === 0)
            <div class="h-full flex items-center justify-center">
                <p class="text-black/50">
                    Belum ada data laporan.
                </p>
            </div>
        @else
            <canvas
                id="dashboardChart"
                data-labels='@json($labels)'
                data-values='@json($values)'
            ></canvas>
        @endif
    </div>

</div>