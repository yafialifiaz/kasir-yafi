@extends('layout')
@section('content')

<div class="card">
    <div class="card-header bg-dark text-white">
        <h5>Form Edit Daftar Produk</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('produk.update', $produk->id) }}" method="POST">
            @csrf
            @method('PUT')        
            <div class="mb-3">
                <label class="col-lg-4">Nama Produk</label>
                <input type="text" name="NamaProduk" class="form-control" placeholder="Nama Produk" value="{{ $produk->NamaProduk }}">
            </div>
            <div class="mb-3">
            <label class="col-lg-4">Harga</label>
                <input type="text" name="Harga" class="form-control" placeholder="Harga" value="{{ $produk->Harga }}">
            </div>
            <div class="mb-3">
            <label class="col-lg-4">Stok</label>
                <input type="text" name="Stok" class="form-control" placeholder="Stok" value="{{ $produk->Stok }}">
            </div>
            <div class="d-flex justify-content-between">
                <input type="submit" name="edit" value="EDIT" class="mt-3 btn btn-success"> &nbsp;
            <a href="{{ route('produk.index') }}" class="mt-3 btn btn-danger">BATAL</a>
        </form>
            </div>
    </div>
</div>


@endsection