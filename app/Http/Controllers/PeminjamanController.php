<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('barang')->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('peminjaman.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'nama_peminjam' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->jumlah > $barang->stok) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi']);
        }

        // Kurangi stok barang
        $barang->stok -= $request->jumlah;
        $barang->save();

        Peminjaman::create($request->all());

        return redirect()->route('peminjaman.index');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $barang = Barang::all();
        return view('peminjaman.edit', compact('peminjaman', 'barang'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'nama_peminjam' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required|in:Dipinjam,Dikembalikan',
        ]);
    
        $barang = Barang::findOrFail($request->barang_id);
        $jumlah_lama = $peminjaman->jumlah;
        $jumlah_baru = $request->jumlah;
    
        // Status tetap Dipinjam → sesuaikan stok berdasarkan selisih
        if ($peminjaman->status == 'Dipinjam' && $request->status == 'Dipinjam') {
            $selisih = $jumlah_baru - $jumlah_lama;
            if ($selisih > 0) {
                if ($selisih > $barang->stok) {
                    return back()->withErrors(['jumlah' => 'Stok tidak cukup']);
                }
                $barang->stok -= $selisih;
            } elseif ($selisih < 0) {
                $barang->stok += abs($selisih);
            }
        }
    
        // Status berubah Dipinjam → Dikembalikan → kembalikan stok
        if ($peminjaman->status == 'Dipinjam' && $request->status == 'Dikembalikan') {
            $barang->stok += $jumlah_lama;
        }
    
        // Status berubah Dikembalikan → Dipinjam → kurangi stok
        if ($peminjaman->status == 'Dikembalikan' && $request->status == 'Dipinjam') {
            if ($jumlah_baru > $barang->stok) {
                return back()->withErrors(['jumlah' => 'Stok tidak cukup']);
            }
            $barang->stok -= $jumlah_baru;
        }
    
        $barang->save();
    
        // Update peminjaman
        $data = $request->all();
    
        // Tambahan: kalau status jadi Dikembalikan → isi tanggal_kembali otomatis
        if ($request->status === 'Dikembalikan') {
            $data['tanggal_kembali'] = now()->toDateString(); // tanggal hari ini
        }
    
        $peminjaman->update($data);
    
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diupdate');
    }
    
    public function destroy(Peminjaman $peminjaman)
    {
        // Jika masih Dipinjam → kembalikan stok
        if ($peminjaman->status === 'Dipinjam') {
            $peminjaman->barang->stok += $peminjaman->jumlah;
            $peminjaman->barang->save();
        }

        $peminjaman->delete();
        return redirect()->route('peminjaman.index');
    }
}
