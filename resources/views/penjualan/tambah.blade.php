@extends('layout')

@section('content')

<div class="card">
    <div class="card-header text-white" style="background-color: #f4a1b2;">
        <h5>Form Penjualan</h5>
    </div>
    <div class="card-body">
        <form id="form-penjualan">
            @csrf

            <!-- Pilih Pelanggan -->
            <div class="mb-3">
                <label for="Pelanggan" class="form-label">Pelanggan</label>
                <select name="PelangganID" id="Pelanggan" class="form-control" required>
                    <option value="">Pilih Pelanggan</option>
                    @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}">{{ $pelanggan->NamaPelanggan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Pilih Produk -->
            <div class="mb-3">
                <label for="Produk" class="form-label">Produk</label>
                <select name="ProdukID" id="Produk" class="form-control" required>
                    <option value="">Pilih Produk</option>
                    @foreach($produks as $produk)
                        <option value="{{ $produk->id }}" data-harga="{{ $produk->Harga }}">{{ $produk->NamaProduk }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Jumlah Produk -->
            <div class="mb-3">
                <label for="JumlahProduk" class="form-label">Jumlah</label>
                <input type="number" name="JumlahProduk" id="JumlahProduk" class="form-control" placeholder="Jumlah Produk" required>
            </div>

            <button type="button" class="btn text-white" id="tambah-keranjang" style="background-color:  #f8d7db; border: none;">Tambah ke Keranjang</button>
            <button type="button" class="btn text-white" id="checkout" style="background-color: #d76a8a; border: none;">Checkout</button>
        </form>
    </div>
</div>

<!-- tabel keranjang -->
<div class="card mt-4">
    <div class="card-header text-white" style="background-color: #d76a8a;">
        <h5>Keranjang Belanja</h5>
    </div>
    <div class="card-body">
        <table class="table" id="keranjang">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- isi keranjang -->
            </tbody>
        </table>
    </div>
</div>

<!-- JQuery & AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let keranjang = [];

    $('#tambah-keranjang').click(function() {
        let produkID = $('#Produk').val();
        let produkNama = $('#Produk option:selected').text();
        let produkHarga = $('#Produk option:selected').data('harga');
        let jumlahProduk = parseInt($('#JumlahProduk').val());

        if (!produkID || !jumlahProduk || jumlahProduk <= 0) {
            alert('Produk dan jumlah harus diisi dengan benar.');
            return;
        }

        // cek kalau produk sudah ada di keranjang
        let existing = keranjang.find(item => item.produkID == produkID);
        if (existing) {
            existing.jumlah += jumlahProduk;
            existing.subtotal = existing.jumlah * produkHarga;
        } else {
            keranjang.push({
                produkID: produkID,
                produkNama: produkNama,
                produkHarga: produkHarga,
                jumlah: jumlahProduk,
                subtotal: produkHarga * jumlahProduk
            });
        }

        renderKeranjang();
        $('#Produk').val('');
        $('#JumlahProduk').val('');
        $('#checkout').prop('disabled', false);
    });

    function renderKeranjang() {
        let tbody = '';
        keranjang.forEach((item, index) => {
            tbody += `
                <tr>
                    <td>${index+1}</td>
                    <td>${item.produkNama}</td>
                    <td>${item.jumlah}</td>
                    <td>${item.produkHarga}</td>
                    <td>${item.subtotal}</td>
                    <td>
                    <button type="button" class="btn btn-sm text-white" style="background-color: #d9536f;" onclick="hapusItem(${index})">
                        Hapus
                    </button>
                    </td>
                </tr>
            `;
        });
        $('#keranjang tbody').html(tbody);
    }

    window.hapusItem = function(index) {
        keranjang.splice(index, 1);
        renderKeranjang();
        if (keranjang.length == 0) {
            $('#checkout').prop('disabled', true);
        }
    }

    $('#checkout').click(function() {
        let pelangganID = $('#Pelanggan').val();
        if (!pelangganID) {
            alert('Pelanggan harus dipilih dulu.');
            return;
        }

        let totalHarga = keranjang.reduce((total, item) => total + item.subtotal, 0);
        let today = new Date();
        let tanggalPenjualan = today.toISOString().split('T')[0]; // yyyy-mm-dd

        $.ajax({
            url: "{{ route('penjualan.store') }}",
            method: "POST",
            data: {
                _token: $('input[name="_token"]').val(),
                PelangganID: pelangganID,
                TanggalPenjualan: tanggalPenjualan,
                TotalHarga: totalHarga,
                items: keranjang
            },
            success: function(response) {
                alert('Transaksi berhasil disimpan!');
                keranjang = [];
                renderKeranjang();
                $('#form-penjualan')[0].reset();
                $('#checkout').prop('disabled', true);
            },
            error: function(xhr) {
                alert('Gagal simpan transaksi.');
                console.log(xhr.responseText);
            }
        });
    });
});
</script>

@endsection
