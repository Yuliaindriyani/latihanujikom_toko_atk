@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h2 class="m-0">Data Detail Penjualan</h2>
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
                    <h3>Detail Penjualan
                        <a class="btn btn-info" href="{{ route('detail_penjualan.create') }}">
                            <i class="fas fa-plus"></i> Tambah Detail Penjualan
                        </a>
                    </h3>
                </div>
                <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Id</th>
                      <th>No Nota</th>
                      <th>Barang</th>
                      <th>Harga</th>
                      <th>Jumlah</th>
                      <th>Subtotal</th>
                      <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($detail_penjualan as $dp)
                        <tr>
                            <!-- Id Detail (misal bisa pakai $dp->id) -->
                            <td>{{ $dp->id }}</td>

                            <!-- Nomor Nota -->
                            <td>{{ $dp->no_nota }}</td>

                            <!-- Nama Barang -->
                            <td>{{ $dp->barang->nama_barang ?? '-' }}</td>

                            <!-- Harga Barang -->
                            <td>{{ number_format($dp->harga, 0, ',', '.') }}</td>

                            <!-- Jumlah -->
                            <td>{{ $dp->jumlah }}</td>

                            <!-- Subtotal -->
                            <td>{{ number_format($dp->harga * $dp->jumlah, 0, ',', '.') }}</td>

                            <!-- Action -->
                            <td>
                                <a class="btn btn-warning btn-sm"
                                    href="{{ route('detail_penjualan.edit', $dp->id) }}">
                                    <i class="fas fa-pen-square"></i> Edit
                                </a>
                                <form action="{{ route('detail_penjualan.destroy', $dp->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin hapus detail ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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
