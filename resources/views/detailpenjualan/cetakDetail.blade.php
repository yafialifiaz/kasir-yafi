<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            margin: 20px;
        }
        .nota {
            max-width: 400px;
            margin: auto;
            border: 1px dashed #333;
            padding: 20px;
        }
        .nota-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .nota-header h5 {
            margin: 0;
            font-weight: bold;
        }
        .table th, .table td {
            padding: 0.3rem;
        }
        .total-row {
            border-top: 2px dashed #333;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            margin-top: 20px;
        }
        @media print {
            .btn-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="nota">
        <div class="nota-header">
            <h5>DREAMY HOME</h5>
            <small>Kutabanjarnegara, Banjarnegara</small><br>
            <small>Telp: 0815-7513-4251</small>
        </div>

        <div class="mb-2">
            <div><strong>No. Nota:</strong> #{{ $penjualan->id }}</div>
            <div><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($penjualan->TanggalPenjualan)->format('d-m-Y') }}</div>
            <div><strong>Pelanggan:</strong> {{ $penjualan->pelanggan->nama ?? '-' }}</div>
        </div>

        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th style="text-align:right">Subtotal</th>
                </tr>
            </thead>
                <tbody>
            @php $no = 1; @endphp
            @foreach($penjualan->detailPenjualans as $detail)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $detail->produk->NamaProduk ?? '-' }}</td>
                    <td>{{ $detail->JumlahProduk }}</td>
                    <td>Rp {{ number_format($detail->Subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
                </tbody>            <tfoot>
                <tr class="total-row">
                    <td colspan="2" class="text-end">Total:</td>
                    <td style="text-align:right">Rp {{ number_format($penjualan->TotalHarga, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            <p>~ Terima kasih ~</p>
        </div>
    </div>

</body>
    <script language="javascript">
        window.print();
    </script>    

</html>
