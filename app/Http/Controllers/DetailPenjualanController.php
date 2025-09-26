<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Pelanggan;
use App\Models\Produk;

class DetailPenjualanController extends Controller
{
    /**
     * Menampilkan daftar penjualan.
     */
    public function index()
    {
        $penjualans = Penjualan::with([
            'pelanggan',          // relasi pelanggan 1 penjualan
            'detailPenjualans.produk'  // relasi detail penjualan & produk
        ])->get();

        return view('detailpenjualan.tampil', compact('penjualans'));
    }

    /**
     * Menampilkan form untuk membuat penjualan baru (opsional).
     */
    public function create()
    {
        $pelanggans = Pelanggan::all();
        $produks = Produk::all();

        return view('detailpenjualan.create', compact('pelanggans', 'produks'));
    }

    public function cetakDetail($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'detailPenjualans.produk'])->findOrFail($id);
    
        return view('detailpenjualan.cetakDetail', compact('penjualan'));
    }
                    

    /**
     * Menyimpan data penjualan baru ke database (opsional).
     */
    public function store(Request $request)
    {
        // validasi & simpan data penjualan baru di sini
    }

    /**
     * Menampilkan detail dari penjualan tertentu (opsional).
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Menampilkan form edit penjualan (opsional).
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Mengupdate data penjualan di database (opsional).
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Menghapus penjualan dan detail penjualannya dari database.
     */
    public function destroy(string $id)
    {
        // hapus detail penjualan dulu
        DetailPenjualan::where('PenjualanID', $id)->delete();

        // lalu hapus penjualannya
        Penjualan::destroy($id);

        return redirect()->route('detailpenjualan.index')->with('success', 'Data penjualan berhasil dihapus.');
    }
}
