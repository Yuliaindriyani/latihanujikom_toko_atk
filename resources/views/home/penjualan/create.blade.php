@extends('layouts.master')
@section('content')

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h2 class="m-0">Tambah Data Penjualan</h2>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Daftar Penjualan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">Tambah Penjualan</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('penjualan.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="no_nota">No Nota</label>
                                <input type="text" class="form-control" id="no_nota" name="no_nota"
                                    value="{{ old('no_nota') }}" placeholder="Masukkan nomor nota" required>
                            </div>

                            <div class="form-group">
                                <label for="id_pelanggan">Pelanggan</label>
                                <select name="id_pelanggan" id="id_pelanggan" class="form-control" required>
                                    <option value="">-- Pilih Pelanggan --</option>
                                    @foreach($pelanggan as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_pelanggan }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="id_barang">Barang</label>
                                <select name="id_barang" id="id_barang" class="form-control" required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach ($barang as $b)
                                        <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="harga">Harga (Rp)</label>
                                <input type="number" class="form-control" id="harga" name="harga" readonly>
                            </div>

                            <div class="form-group">
                                <label for="jumlah">Jumlah</label>
                                <input type="number" class="form-control" id="jumlah" name="jumlah" value="1" min="1">
                            </div>

                            <div class="form-group">
                                <label for="total">Total (Rp)</label>
                                <input type="number" class="form-control" id="total" name="total" readonly>
                            </div>

                            <div class="form-group">
                                <label for="bayar">Bayar (Rp)</label>
                                <input type="number" class="form-control" id="bayar" name="bayar" required>
                            </div>

                            <div class="form-group">
                                <label for="kembalian">Kembalian (Rp)</label>
                                <input type="number" class="form-control" id="kembalian" name="kembalian" required>
                            </div>

                            <div class="form-group">
                                <label for="diskon">Diskon (%)</label>
                                <input type="number" class="form-control" id="diskon" name="diskon" value="0">
                            </div>

                            <div class="form-group">
                                <label for="id_kasir">Kasir</label>
                                <select name="id_kasir" id="id_kasir" class="form-control" required>
                                    <option value="">-- Pilih Kasir --</option>
                                    @foreach($kasir as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

{{-- Script untuk ambil harga otomatis --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#id_barang').on('change', function() {
        let id = $(this).val();
        if (id) {
            $.get('/get-barang/' + id, function(data) {
                $('#harga').val(data.harga);
                hitungTotal();
            });
        } else {
            $('#harga').val('');
            $('#total').val('');
        }
    });

    $('#jumlah, #diskon').on('input', function() {
        hitungTotal();
    });

    function hitungTotal() {
        let harga = parseFloat($('#harga').val()) || 0;
        let jumlah = parseInt($('#jumlah').val()) || 0;
        let diskon = parseFloat($('#diskon').val()) || 0;

        let subtotal = harga * jumlah;
        let total = subtotal - (subtotal * (diskon / 100));
        $('#total').val(total);
    }
</script>

@endsection
