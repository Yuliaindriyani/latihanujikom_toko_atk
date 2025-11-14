@extends('layouts.master')
@section('title', 'Edit Detail Penjualan')
@section('content')

<div class="content-wrapper">
 <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>Halaman Edit Data Detail Penjualan</h3>
                        <a class="btn btn-info" href="/detail_penjualan">Kembali</a>
                </div>
                <div class="card-body">
        <form action="{{ route('detail_penjualan.update') }}" method="post" enctype="multipart/form-data">
            @csrf

             <div class="mb-3">
            <label for="" class="form-label">No Nota</label>
            <select name="no_nota" id="no_nota" class="form-control @error('no_nota') is-invalid @enderror" required>
                <option value="">-- Pilih Nota --</option>
                @foreach ($penjualans as $penjualan)
                    <option value="{{ $penjualan->id }}" {{ old('no_nota') == $penjualan->id ? 'selected' : '' }}>
                        {{ $penjualan->id }} - {{ $penjualan->tgl }}
                    </option>
                @endforeach
            </select>
            @error('no_nota')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
       <div class="mb-3">
            <label for="" class="form-label">Barang</label>
            <select name="id_barang" id="id_barang" class="form-control @error('id_barang') is-invalid @enderror" required>
                <option value="">-- Pilih Barang --</option>
                @foreach ($barangs as $barang)
                    <option value="{{ $barang->id }}" {{ old('id_barang') == $barang->id ? 'selected' : '' }}>
                        {{ $barang->nama_barang }} - (Harga: {{ number_format($barang->harga,0,',','.') }})
                    </option>
                @endforeach
            </select>
            @error('id_barang')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Harga</label>
            <input type="number" name="harga" id="harga" value="{{ old('harga') }}" class="form-control @error('harga') is-invalid @enderror" required>
            @error('harga')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
         <div class="mb-3">
            <label for="" class="form-label">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah') }}" class="form-control @error('jumlah') is-invalid @enderror" required>
            @error('jumlah')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <button type="sumbit" class="btn btn-primary">Update</button>
        <a class="btn btn-warning" href="{{ route('detail_penjualan.index') }}">Kembali ke Index Detail Penjualan</a>
               </form>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
</div>
    </section>
    <!-- /.content -->
  </div>
  @endsection
