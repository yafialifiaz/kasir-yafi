@extends('layout')

@section('content')

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card mx-auto" style="max-width: 500px;">
    <div class="card-body">
        <h5 class="card-title mb-3">Reset Password untuk: <strong>{{ $user->name }}</strong></h5>
        <form action="{{ route('user.reset-password-custom', $user->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="default_password" class="form-label">Konfirmasi Password Default</label>
                <input type="password" name="default_password" id="default_password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="new_password" class="form-label">Password Baru</label>
                <input type="password" name="new_password" id="new_password" class="form-control" required minlength="6">
            </div>

            <div class="mb-3">
                <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" required minlength="6">
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">Reset Password</button>
            </div>
        </form>
    </div>
</div>

@endsection
