@extends('layouts.master')

@section('content')

<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h2 class="m-0">Edit Data Penjualan</h2>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Edit Penjualan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /Header -->

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow">
                        <div class="card-header bg-warning text-white">
                            <h3 class="card-title mb-0"><i class="fas fa-edit"></i> Form Edit Penjualan</h3>
                        </div>
                        <div class="card-body">

                            {{-- Pesan Error --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- Form --}}
                            <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                {{-- No Nota --}}
                                <div class="form-group">
                                    <label for="no_nota">No Nota</label>
                                    <input type="text" class="form-control" id="no_nota" name="no_nota"
                                        value="{{ old('no_nota', $penjualan->no_nota) }}" readonly>
                                </div>

                                {{-- Pelanggan --}}
                                <div class="form-group">
                                    <label for="id_pelanggan">Pelanggan</label>
                                    <select name="id_pelanggan" id="id_pelanggan" class="form-control" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        @foreach ($pelanggan as $p)
                                            <option value="{{ $p->id }}"
                                                {{ old('id_pelanggan', $penjualan->id_pelanggan) == $p->id ? 'selected' : '' }}>
                                                {{ $p->nama_pelanggan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Barang --}}
                                <div class="form-group">
                                    <label for="id_barang">Barang</label>
                                    <select name="id_barang" id="id_barang" class="form-control" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach ($barang as $b)
                                            <option value="{{ $b->id }}"
                                                data-harga="{{ $b->harga }}"
                                                {{ old('id_barang', $penjualan->id_barang) == $b->id ? 'selected' : '' }}>
                                                {{ $b->nama_barang }} - Rp {{ number_format($b->harga, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Jumlah --}}
                                <div class="form-group">
                                    <label for="jumlah">Jumlah</label>
                                    <input type="number" class="form-control" id="jumlah" name="jumlah"
                                        value="{{ old('jumlah', $penjualan->jumlah) }}" min="1" required>
                                </div>

                                {{-- Tanggal --}}
                                <div class="form-group">
                                    <label for="tgl">Tanggal</label>
                                    <input type="date" class="form-control" id="tgl" name="tgl"
                                        value="{{ old('tgl', $penjualan->tgl) }}" required>
                                </div>

                                {{-- Total --}}
                                <div class="form-group">
                                    <label for="total">Total (Rp)</label>
                                    <input type="number" class="form-control" id="total" name="total"
                                        value="{{ old('total', $penjualan->total) }}" readonly required>
                                </div>

                                {{-- Diskon --}}
                                <div class="form-group">
                                    <label for="diskon">Diskon (%)</label>
                                    <input type="number" class="form-control" id="diskon" name="diskon"
                                        value="{{ old('diskon', $penjualan->diskon) }}" min="0" max="100">
                                </div>

                                {{-- Bayar --}}
                                <div class="form-group">
                                    <label for="bayar">Bayar (Rp)</label>
                                    <input type="number" class="form-control" id="bayar" name="bayar"
                                        value="{{ old('bayar', $penjualan->bayar) }}" required>
                                </div>

                                {{-- Kembalian --}}
                                <div class="form-group">
                                    <label for="kembalian">Kembalian (Rp)</label>
                                    <input type="number" class="form-control" id="kembalian" name="kembalian"
                                        value="{{ old('kembalian', $penjualan->kembalian) }}" readonly>
                                </div>

                                {{-- Kasir --}}
                                <div class="form-group">
                                    <label for="id_kasir">Kasir</label>
                                    <select name="id_kasir" id="id_kasir" class="form-control" required>
                                        @foreach ($kasir as $k)
                                            <option value="{{ $k->id }}"
                                                {{ old('id_kasir', $penjualan->id_kasir) == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Status --}}
                                <div class="form-group">
                                    <label for="status">Status Pembayaran</label>
                                    <input type="text" class="form-control" id="status" name="status"
                                        value="{{ old('status', $penjualan->status ?? 'Belum Lunas') }}" readonly>
                                </div>

                                {{-- Tombol --}}
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection

@section('scripts')
<script>
    const barangSelect = document.getElementById('id_barang');
    const jumlahInput = document.getElementById('jumlah');
    const totalInput = document.getElementById('total');
    const bayarInput = document.getElementById('bayar');
    const diskonInput = document.getElementById('diskon');
    const kembalianInput = document.getElementById('kembalian');
    const statusInput = document.getElementById('status');

    // Fungsi hitung total otomatis
    function updateTotal() {
        const selected = barangSelect.options[barangSelect.selectedIndex];
        const harga = parseFloat(selected.getAttribute('data-harga')) || 0;
        const jumlah = parseInt(jumlahInput.value) || 0;
        const diskon = parseFloat(diskonInput.value) || 0;

        const totalSebelumDiskon = harga * jumlah;
        const totalSesudahDiskon = totalSebelumDiskon - (totalSebelumDiskon * (diskon / 100));
        totalInput.value = totalSesudahDiskon.toFixed(0);

        updateKembalian();
    }

    // Fungsi hitung kembalian
    function updateKembalian() {
        const total = parseFloat(totalInput.value) || 0;
        const bayar = parseFloat(bayarInput.value) || 0;
        const kembalian = bayar - total;
        kembalianInput.value = kembalian >= 0 ? kembalian.toFixed(0) : 0;

        updateStatus();
    }

    // Fungsi update status otomatis
    function updateStatus() {
        const total = parseFloat(totalInput.value) || 0;
        const bayar = parseFloat(bayarInput.value) || 0;
        statusInput.value = bayar >= total && total > 0 ? 'Lunas' : 'Belum Lunas';
    }

    // Event listeners
    barangSelect.addEventListener('change', updateTotal);
    jumlahInput.addEventListener('input', updateTotal);
    bayarInput.addEventListener('input', updateKembalian);
    diskonInput.addEventListener('input', updateTotal);
</script>
@endsection
