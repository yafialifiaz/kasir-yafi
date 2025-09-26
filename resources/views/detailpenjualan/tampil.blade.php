@extends('layout')

@section('content')
<div class="card shadow mb-4">
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />
    <div class="card-header text-white" style="background-color: #d76a8a;">
        <h4 class="mb-0">Daftar Penjualan</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle" id="tabel-penjualan">
                <thead style="background-color: #f8d7da; color: #842029;">
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Nama Produk</th>
                        <th>Jumlah Produk</th>
                        <th>Total Harga</th>
                        <th>Tanggal Penjualan</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualans as $penjualan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $penjualan->pelanggan->NamaPelanggan }}</td>
                            <td>
                                @if($penjualan->DetailPenjualans->isNotEmpty())
                                    {{ $penjualan->DetailPenjualans[0]->produk->NamaProduk }}
                                @else
                                    Tidak ada produk
                                @endif
                            </td>
                            <td>
                                @if($penjualan->DetailPenjualans->isNotEmpty())
                                    @foreach($penjualan->DetailPenjualans as $detail)
                                        {{ $detail->produk->NamaProduk }} ({{ $detail->JumlahProduk }}),
                                    @endforeach
                                @else
                                    Tidak ada produk
                                @endif
                            </td>
                            <td>Rp{{ number_format($penjualan->TotalHarga, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($penjualan->created_at)->format('d-m-Y') }}</td>
                            <td>
                                <a href="{{ route('cetakDetail', $penjualan->id) }}" class="btn btn-sm btn-primary">Cetak Detail</a>
                                {{-- <form action="{{ route('detailpenjualan.destroy', $penjualan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus penjualan ini?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form> --}}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
