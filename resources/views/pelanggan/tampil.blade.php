@extends('layout')
@section('content')
    <h1>Daftar Pelanggan</h1>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('pelanggan.create') }}" class="btn" style="background-color: #f4a1b2; color: white;">Tambah Data</a>
    </div>
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

    <table class="table table-bordered table-striped text-center">
        <thead style="background-color: #f8d7db;">
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Alamat</th>
                <th>Nomor Telepon</th>
                <th>Opsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pelanggan as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->NamaPelanggan }}</td>
                    <td>{{ $item->Alamat }}</td>
                    <td>{{ $item->NomorTelepon }}</td>
                    <td>
                        <a href="{{ route('pelanggan.edit', $item->id) }}" class="btn btn-sm" style="background-color: #f4a1b2; color: white;">Edit</a>
                        <form action="{{ route('pelanggan.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data pelanggan.</td>
                </tr>
            @endforelse                
        </tbody>
    </table>
@endsection
