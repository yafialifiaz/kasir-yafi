@extends('layout')

@section('content')

<div class="card">
    <div class="card-header" style="background-color: #d76a8a; color: white;">
        <h5>Form Tambah Pengguna</h5>
    </div>
    <div class="card-body">
        <div class="card-body">

    {{-- alert kalau konfirmasi password salah --}}
    @if ($errors->has('password'))
        <div class="alert alert-danger">
            {{ $errors->first('password') }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <!-- input lainnya tetap -->

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="mb-3">
                <label class="col-lg-4">Nama</label>
                <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label class="col-lg-4">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
            </div>

            <div class="mb-3">
                <label class="col-lg-4">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password">
            </div>

            <div class="mb-3">
                <label class="col-lg-4">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password">
            </div>

            <div class="mb-3">
                <label class="col-lg-4">Role</label>
                <select name="role" class="form-select">
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="kasir">Kasir</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="mt-3 btn" style="background-color: #f4a1b2; color: white;">REGISTER</button>
                <a href="{{ route('register.index') }}" class="mt-3 btn btn-danger">BATAL</a>
            </div>
        </form>
    </div>
</div>

@endsection
