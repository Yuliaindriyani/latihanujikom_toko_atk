@extends('layouts.master')
@section('title', 'Data Detail Penjualan')
@section('content')


<div class="content-wrapper">


    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3 class="m-0">Data Detail Penjualan</h3>
            <a href="{{ route('detail_penjualan.create') }}">
            </a>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active"><h8>Data Detail Penjualan</h8></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3>Daftar Detail Penjualan</h3>
                </div>
                <div class="card-body">
               <form action="{{ route('detail_penjualan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

         <div class="mb-3">
            <label for="" class="form-label">No Nota</label>
            <select name="no_nota" id="no_nota" class="form-control @error('no_nota') is-invalid @enderror" required>
                <option value="">-- Pilih Nota --</option>
                @foreach ($penjualan as $p)
                    <option value="{{ $p->id }}" {{ old('no_nota') == $p->id ? 'selected' : '' }}>
                        {{ $p->id }} - {{ $p->tgl }}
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
                @foreach ($barang as $b)
                    <option value="{{ $b->id }}" {{ old('id_barang') == $b->id ? 'selected' : '' }}>
                        {{ $b->nama_barang }} - (Harga: {{ number_format($b->harga,0,',','.') }})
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

        <button type="sumbit" class="btn btn-primary">Sumbit</button>
        <a class="btn btn-warning" href="{{ route('detail_penjualan.index') }}">Kembali ke Index Detail penjualan</a>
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
