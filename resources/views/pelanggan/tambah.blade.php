@extends('layout')
@section('content')

<div class="card">
    <div class="card-header" style="background-color: #d76a8a; color: white;">
        <h5>Form Tambah Daftar Pelanggan</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="col-lg-4">Nama Pelanggan</label>
                <input type="text" name="NamaPelanggan" class="form-control" placeholder="Nama Pelanggan">
            </div>
            <div class="mb-3">
                <label class="col-lg-4">Alamat</label>
                <input type="text" name="Alamat" class="form-control" placeholder="Alamat">
            </div>
            <div class="mb-3">
                <label class="col-lg-4">Nomor Telepon</label>
                <input type="text" name="NomorTelepon" class="form-control" placeholder="Nomor Telepon">
            </div>
            <div class="d-flex justify-content-between">
                <input type="submit" name="simpan" value="SIMPAN" class="mt-3 btn" style="background-color: #f4a1b2; color: white;"> &nbsp;
                <a href="{{ route('pelanggan.index') }}" class="mt-3 btn btn-danger">BATAL</a>
            </div>
        </form>
    </div>
</div>

@endsection
