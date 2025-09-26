@extends('layout')
@section('content')

<div class="card shadow mb-4">
    <div class="card-header" style="background-color: #d76a8a; color: white;">
        <h5>Form Tambah Daftar Produk</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('produk.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="NamaProduk" class="col-lg-4 col-form-label">Nama Produk</label>
                <input type="text" name="NamaProduk" id="NamaProduk" class="form-control" placeholder="Nama Produk" required>
            </div>
            <div class="mb-3">
                <label for="Harga" class="col-lg-4 col-form-label">Harga</label>
                <input type="number" name="Harga" id="Harga" class="form-control" placeholder="Harga" required>
            </div>
            <div class="mb-3">
                <label for="Stok" class="col-lg-4 col-form-label">Stok</label>
                <input type="number" name="Stok" id="Stok" class="form-control" placeholder="Stok" required>
            </div>
            <div class="d-flex justify-content-between mt-3">
                <input type="submit" name="simpan" value="SIMPAN" class="btn text-white" style="background-color: #f4a1b2;">
                <a href="{{ route('produk.index') }}" class="btn btn-danger">BATAL</a>
            </div>
        </form>
    </div>
</div>

@endsection
