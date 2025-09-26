@extends('layout')
@section('content')

<h1 class="mb-4">Daftar Produk</h1>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('produk.create') }}" class="btn text-white" style="background-color: #d76a8a;">Tambah Data</a>
</div>
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead style="background-color: #f8d7db;">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->NamaProduk }}</td>
                            <td>Rp{{ number_format($item->Harga, 0, ',', '.') }}</td>
                            <td>{{ $item->Stok }}</td>
                            <td>
                                <a href="{{ route('produk.edit', $item->id) }}" class="btn btn-sm text-white" style="background-color: #f4a1b2;">Edit</a>
                                <form action="{{ route('produk.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data produk.</td>
                        </tr>
                    @endforelse                
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
