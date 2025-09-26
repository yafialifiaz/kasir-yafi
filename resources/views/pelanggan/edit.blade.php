@extends('layout')
@section('content')

<div class="card">
    <div class="card-header bg-dark text-white">
        <h5>Edit Daftar Pelanggan</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
            @csrf
            @method('PUT')
                <div class="mb-3">
                <label class="col-lg-4">Nama Pelanggan</label>
                <input type="text" name="NamaPelanggan" class="form-control" placeholder="Nama Pelanggan" value=" {{ $pelanggan->NamaPelanggan }}">
            </div>
            <div class="mb-3">
            <label class="col-lg-4">Alamat</label>
                <input type="text" name="Alamat" class="form-control" placeholder="Alamat" value=" {{ $pelanggan->Alamat }} ">
            </div>
            <div class="mb-3">
            <label class="col-lg-4">Nomor Telepon</label>
                <input type="text" name="NomorTelepon" class="form-control" placeholder="NomorTelepon" value="{{ $pelanggan->NomorTelepon }}">
            </div>
            <div class="d-flex justify-content-between">
                <input type="submit" name="edit" value="EDIT" class="mt-3 btn btn-success"> &nbsp;
            <a href="{{ route('pelanggan.index') }}" class="mt-3 btn btn-danger">BATAL</a>
        </form>
            </div>
    </div>
</div>


@endsection