@extends('layouts.master')
@section('title', 'Edit Kasir')
@section('content')

<div class="content-wrapper">
 <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>Halaman Edit Data Kasir</h3>
                        <a class="btn btn-info" href="/kasir">Kembali</a>
                </div>
                <div class="card-body">
        <form action="{{ route('kasir.update') }}" method="post" enctype="multipart/form-data">
            @csrf

        <div class="mb-3">
            <label for="" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{}}" required>
            @error('nama')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
         <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('jumlah') is-invalid @enderror" required>
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <button type="sumbit" class="btn btn-primary">Update</button>
        <a class="btn btn-warning" href="{{ route('kasir.index') }}">Kembali ke Index Kasir</a>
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
