@props(['laporanTerbaru' => []])
<div class="flex flex-col w-full h-fit bg-egg my-shadow p-4 rounded-xl gap-4">
    <div>
        <h1 class="text-xl font-semibold text-black">Laporan terbaru</h1>
    </div>
    <div>
        @if ($laporanTerbaru->isEmpty())
             <div class="flex flex-col gap-4 justify-center items-center w-full bg-white/50 rounded-xl p-8 text-center">
                <h3 class="text-xl font-semibold text-black">
                    Belum Ada Laporan
                </h3>
            </div>
        @else
        <table class=" bg-white/50 my-table">
            <thead>
                <tr>
                    <th>Pelapor</th>
                    <th>No. Telp</th>
                    <th>Lokasi</th>
                    <th>Waktu</th>
                    <th>Status</th>
                </tr>
            </thead>
            @foreach ($laporanTerbaru as  $laporan)                         
                <tr>
                    <td data-label="nama"><a class="text-primary hover:underline line-clamp-1" href="{{ route('detail-laporan', $laporan) }}" >{{ Str::limit($laporan['nama'], 40) }}</a></td>
                    <td data-label="No. Telp">{{ $laporan->no_hp }}</td>
                    <td data-label="Lokasi">{{ Str::limit($laporan['lokasi'], 50) }}</td>
                    <td data-label="Waktu">{{ $laporan->created_at->diffForHumans() }}</td>
                    <td data-label="status">
                        <div class="flex items-center justify-end md:justify-start gap-2">
                            <div  class="w-3 h-3 rounded-full {{ match($laporan->status) {
                                'selesai' => 'bg-selesai',
                                'diproses' => 'bg-diproses',                               
                            } }}"></div>
                            <span>{{ ucfirst($laporan['status']) }}</span>
                        </div>
                    </td>
                </tr>
            @endforeach
        </table>
        @endif
    </div>
    <div>
        <a href="{{ route('laporan') }}" class="text-sm text-primary hover:underline ">Lihat lebih banyak . . .</a>
    </div>
</div>