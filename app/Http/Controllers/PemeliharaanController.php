<?php

namespace App\Http\Controllers;

use App\Models\Pemeliharaan;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemeliharaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search ?? null;
        
        $pemeliharaans = Pemeliharaan::with(['barang', 'user'])
            ->when($search, function ($query, $search) {
                $query->where('kode_pemeliharaan', 'like', '%' . $search . '%')
                      ->orWhereHas('barang', function($q) use ($search) {
                          $q->where('nama_barang', 'like', '%' . $search . '%')
                            ->orWhere('kode_barang', 'like', '%' . $search . '%');
                      });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        
        return view('pemeliharaan.index', [
            'titlePage' => 'Data Pemeliharaan',
            'pemeliharaans' => $pemeliharaans
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        
        return view('pemeliharaan.create', [
            'titlePage' => 'Tambah Pemeliharaan',
            'barangs' => $barangs,
            'pemeliharaan' => new Pemeliharaan()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pemeliharaan' => 'required|date',
            'jenis_pemeliharaan' => 'required|in:Rutin,Perbaikan,Pengecekan,Pembersihan',
            'deskripsi' => 'required|string',
            'biaya' => 'nullable|numeric|min:0',
            'teknisi' => 'nullable|string|max:150',
            'status' => 'required|in:Dijadwalkan,Sedang Dikerjakan,Selesai,Dibatalkan',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_pemeliharaan',
            'catatan' => 'nullable|string'
        ]);

        // Generate kode pemeliharaan
        $count = Pemeliharaan::count();
        $validated['kode_pemeliharaan'] = 'PML' . date('Ymd') . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        $validated['user_id'] = Auth::id();

        // Set default biaya jika kosong
        if (!isset($validated['biaya'])) {
            $validated['biaya'] = 0;
        }

        Pemeliharaan::create($validated);

        return redirect()->route('pemeliharaan.index')
            ->with('success', 'Data pemeliharaan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pemeliharaan $pemeliharaan)
    {
        return view('pemeliharaan.show', [
            'titlePage' => 'Detail Pemeliharaan',
            'pemeliharaan' => $pemeliharaan->load(['barang', 'user'])
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pemeliharaan $pemeliharaan)
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        
        return view('pemeliharaan.edit', [
            'titlePage' => 'Edit Pemeliharaan',
            'pemeliharaan' => $pemeliharaan,
            'barangs' => $barangs
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pemeliharaan $pemeliharaan)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pemeliharaan' => 'required|date',
            'jenis_pemeliharaan' => 'required|in:Rutin,Perbaikan,Pengecekan,Pembersihan',
            'deskripsi' => 'required|string',
            'biaya' => 'nullable|numeric|min:0',
            'teknisi' => 'nullable|string|max:150',
            'status' => 'required|in:Dijadwalkan,Sedang Dikerjakan,Selesai,Dibatalkan',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_pemeliharaan',
            'catatan' => 'nullable|string'
        ]);

        // Set default biaya jika kosong
        if (!isset($validated['biaya'])) {
            $validated['biaya'] = 0;
        }

        $pemeliharaan->update($validated);

        return redirect()->route('pemeliharaan.index')
            ->with('success', 'Data pemeliharaan berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pemeliharaan $pemeliharaan)
    {
        $pemeliharaan->delete();
        
        return redirect()->route('pemeliharaan.index')
            ->with('success', 'Data pemeliharaan berhasil dihapus.');
    }
}