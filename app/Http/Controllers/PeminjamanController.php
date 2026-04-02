<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search ?? null;
        
        $peminjamen = Peminjaman::with(['barang', 'user'])
            ->when($search, function ($query, $search) {
                $query->where('kode_peminjaman', 'like', '%' . $search . '%')
                      ->orWhere('nama_peminjam', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        
        return view('peminjaman.index', [
            'titlePage' => 'Data Peminjaman',
            'peminjamen' => $peminjamen
        ]);
    }

    public function create()
    {
        $barangs = Barang::where('jumlah', '>', 0)->get();
        
        return view('peminjaman.create', [
            'titlePage' => 'Tambah Peminjaman',
            'barangs' => $barangs,
            'peminjaman' => new Peminjaman()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'nama_peminjam' => 'required|string|max:150',
            'no_identitas' => 'required|string|max:50',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after:tanggal_pinjam',
            'keterangan' => 'nullable|string'
        ]);

        // Cek stok barang
        $barang = Barang::find($validated['barang_id']);
        if ($barang->jumlah < $validated['jumlah_pinjam']) {
            return back()->with('error', 'Stok barang tidak mencukupi.');
        }

        // Generate kode peminjaman
        $count = Peminjaman::count();
        $validated['kode_peminjaman'] = 'PJM' . date('Ymd') . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        $validated['user_id'] = Auth::id();

        // Kurangi stok barang
        $barang->decrement('jumlah', $validated['jumlah_pinjam']);

        Peminjaman::create($validated);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function show(Peminjaman $peminjaman)
    {
        return view('peminjaman.show', [
            'titlePage' => 'Detail Peminjaman',
            'peminjaman' => $peminjaman->load(['barang', 'user'])
        ]);
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status == 'dikembalikan') {
            return back()->with('error', 'Barang sudah dikembalikan.');
        }

        // Kembalikan stok barang
        $peminjaman->barang->increment('jumlah', $peminjaman->jumlah_pinjam);
        
        // Update status
        $peminjaman->update([
            'tanggal_kembali' => now(),
            'status' => 'dikembalikan'
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dikembalikan.');
    }
}