<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'       => 'required|max:100',
            'no_hp'      => 'required|max:20',
            'lokasi'     => 'required',
            'latitude'   => 'nullable|numeric',
            'longitude'  => 'nullable|numeric',
            'deskripsi'  => 'required',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('foto')) {

        $validated['foto'] = $request
            ->file('foto')
            ->store('laporan', 'public');
        
        Laporan::create($validated);
        return redirect()->back()->with(
            'success',
            'Laporan berhasil dikirim.'
        );    
    }
    }

    public function index(Request $request)
    {
        $query = Laporan::query()
            ->latest();

        // Search berdasarkan nama, no_hp, atau lokasi
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                ->orWhere('no_hp', 'like', '%' . $request->search . '%')
                ->orWhere('lokasi', 'like', '%' . $request->search . '%');
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $dataLaporan = $query
            ->paginate(15)
            ->withQueryString();

        return view('laporan', [
            'data_laporan' => $dataLaporan,
        ]);
    }

    public function show(Laporan $laporan)
    {
        return view(
            'detail_laporan',
            compact('laporan')
        );
    }
    public function destroy(Laporan $laporan)
    {
        
        Storage::disk('public')
            ->delete($laporan->foto);
        
        $laporan->delete();
        return redirect()
            ->route('laporan')
            ->with(
                'success',
                'Aduan berhasil dihapus.'
            );
    }
    public function updateStatus(
        Request $request,
        Laporan $laporan
    )
    {
        $request->validate([
            'status' => [
                'required',
                'in:selesai'
            ]
        ]);

        $laporan->update([
            'status' => $request->status
        ]);

        return back()->with(
            'success',
            'Status berhasil diperbarui.'
        );
    }
}