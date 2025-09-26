<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembelian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2, h4 {
            text-align: center;
        }
        .info {
            margin-top: 20px;
        }
        .info p {
            margin: 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f8d7da;
            color: #842029;
        }
        .total-row td {
            font-weight: bold;
            text-align: right;
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <h2>Laporan Pembelian Bulan {{ $bulan }} Tahun {{ $tahun }}</h2>

    @if(count($data) > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th>To  tal Harga</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $no = 1;
                    $totalPendapatan = 0;
                @endphp

                @foreach($data as $penjualan)
                    @foreach($penjualan->detail as $detail)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ \Carbon\Carbon::parse($penjualan->created_at)->format('d-m-Y') }}</td>
                        <td>{{ optional($detail->produk)->NamaProduk ?? 'Produk tidak ditemukan' }}</td>
                        <td>{{ $detail->JumlahProduk }}</td>
                        <td>Rp {{ number_format($detail->Subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @php
                        $totalPendapatan += $detail->Subtotal;
                    @endphp
                    @endforeach
                @endforeach

                <!-- Total baris -->
                <tr class="total-row">
                    <td colspan="5">Total Pendapatan Bulan Ini</td>
                    <td>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    @else
        <p>Tidak ada data pembelian untuk bulan dan tahun ini.</p>
    @endif
</body>
    <script language="javascript">
        window.print();
    </script>    

</html>
