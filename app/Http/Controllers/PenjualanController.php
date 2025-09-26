<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $penjualans = Penjualan::with([
        'pelanggan',
        'detailPenjualans.produk'
    ])->latest()->get();

    $pelanggans = Pelanggan::all();
    $produks = Produk::all();

    return view('penjualan.tambah', compact('penjualans', 'pelanggans', 'produks'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produks = Produk::all();
        $pelanggans = Pelanggan::all();
        return view('penjualan.create', compact('produks', 'pelanggans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'PelangganID' => 'required|exists:pelanggans,id',
        'TanggalPenjualan' => 'required|date',
        'TotalHarga' => 'required|numeric',
        'items' => 'required|array',
    ]);

    // simpan data penjualan utama
    $penjualan = Penjualan::create([
        'TanggalPenjualan' => $validated['TanggalPenjualan'],
        'TotalHarga' => $validated['TotalHarga'],
        'PelangganID' => $validated['PelangganID'],
    ]);

    foreach ($validated['items'] as $item) {
        // cari produk berdasarkan ID
        $produk = Produk::find($item['produkID']);

        // pastikan stok cukup
        if ($produk->Stok < $item['jumlah']) {
            return response()->json([
                'success' => false,
                'message' => "Stok produk {$produk->NamaProduk} tidak mencukupi!"
            ], 400);
        }

        // kurangi stok
        $produk->Stok -= $item['jumlah'];
        $produk->save();

        // simpan detail penjualan
        DetailPenjualan::create([
            'PenjualanID' => $penjualan->id,
            'ProdukID' => $item['produkID'],
            'JumlahProduk' => $item['jumlah'],
            'Subtotal' => $item['subtotal'],
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Transaksi berhasil disimpan dan stok diperbarui.'
    ]);
}
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    // hapus semua detail penjualan yang terkait
    DetailPenjualan::where('PenjualanID', $id)->delete();

    // hapus penjualannya
    Penjualan::destroy($id);

    return redirect()->route('detailpenjualan.index')->with('success', 'Data penjualan berhasil dihapus.');
}

}