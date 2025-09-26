@extends('layout')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Filter Laporan</title>
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />

</head>
<body>
    <h2>Laporan Penjualan</h2>
    <form method="POST" action="{{ route('laporan.cetak') }}" target="_blank">
        @csrf
        <label>Bulan:</label>
        <select name="bulan">
            @foreach(range(1, 12) as $bln)
                <option value="{{ $bln }}">{{ DateTime::createFromFormat('!m', $bln)->format('F') }}</option>
            @endforeach
        </select>

        <label>Tahun:</label>
        <select name="tahun">
            <option value="2025">2025</option>
        </select>

        <button type="submit">Cetak</button>
    </form>
</body>
</html>
@endsection
