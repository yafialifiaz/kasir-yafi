@extends('layout')

@section('title', 'Daftar User')

@section('content')
<h1>Daftar User</h1>

<div class="mb-3">
    <a href="{{ route('register.create') }}" class="btn btn-sm" style="background-color: #f4a1b2; color: white;">Tambah User</a>
</div>

<table class="table table-bordered text-center">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($users as $user)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>
                <div class="d-flex gap-2 align-items-center justify-content-center ">
                <a href="{{ route('user.reset-password-custom', $user->id) }}" class="btn btn-warning btn-sm">Reset Password</a>
                <form action="{{ route('register.destroy', $user->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Belum ada user terdaftar.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
