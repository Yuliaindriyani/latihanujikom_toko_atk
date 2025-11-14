@extends('layouts.master')
@section('title', 'Data Kasir')
@section('content')

<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h2 class="m-0">Data Kasir</h2>
            <a href="{{ route('kasir.create') }}"></a>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Data Kasir</li>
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
                    <h3>Daftar Kasir</h3>
                </div>
                <div class="card-body">
               <form action="{{ route('kasir.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
            <label for="" class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" id="" placeholder=""
            value="{{ old('nama') }}" />
            @error('nama')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
        </div>
         <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input type="text" class="form-control" name="email" id="" placeholder=""
            value="{{ old('email') }}" />
            @error('email')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="" placeholder=""
            value="{{ old('password') }}" />
            @error('password')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
        </div>

        <button type="sumbit" class="btn btn-primary">Sumbit</button>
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
