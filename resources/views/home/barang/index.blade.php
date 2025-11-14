@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h2 class="m-0">Data Barang</h2>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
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
                    <h3>Barang
                        <a class="btn btn-info" href="{{ route('barang.create') }}"><i class="fas fa-plus"></i>Tambah Barang</a>
                    </h3>
                </div>
                <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Id</th>
                      <th>Photo</th>
                      <th>Nama_barang</th>
                      <th>Harga</th>
                      <th>satuan</th>
                      <th>Stok</th>
                      <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barang as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @empty($b->photo)
                                    <img src="{{ url('image/nophoto.jpg') }}" alt="" class="rounded"
                                        style="width: 100%; max-width: 100px; height: auto">
                                @else
                                    <img src="{{ url('image') }}/{{ $b->photo }}" alt=""
                                        class="rounded" style="width: 100%; max-width: 100px; height: auto">
                                @endempty
                            </td>
                            <td>{{ $b->nama_barang }}</td>
                            <td>{{ $b->harga }}</td>
                            <td>{{ $b->satuan }}</td>
                            <td>{{ $b->stok }}</td>
                            <td>
                            <a class="btn btn-warning btn-sm"
                                href="{{ route('barang.edit', $b->id) }}"><i class="fas fa-pen-square"></i>Edit</a>
                            <form action="{{ route('barang.destroy', $b->id) }}" method="POST" style="display:inline;" onclick="return confirm('Yakin ingin hapus barang ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
                            </form>
                            </td>
                        </tr>
                      @endforeach
                  </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
    </section>

  </div>
  @endsection
