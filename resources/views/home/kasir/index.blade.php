@extends('layouts.master')
@section('content')
<div class="content-wrapper">
  <!-- Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h2 class="m-0">Data Kasir</h2>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Data Kasir</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0">Kasir</h3>
          <a class="btn btn-info btn-sm" href="{{ route('kasir.create') }}">
            <i class="fas fa-plus"></i> Tambah Kasir
          </a>
        </div>

        <div class="card-body p-3">
          <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
              <thead class="table">
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>Password</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($kasir as $k)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $k->nama }}</td>
                    <td>{{ $k->email }}</td>
                    <td>{{ $k->password }}</td>
                    <td>
                      <a class="btn btn-warning btn-sm" href="{{ route('kasir.edit', $k->id) }}">
                        <i class="fas fa-pen-square"></i> Edit
                      </a>
                      <form action="{{ route('kasir.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin hapus kasir ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                          <i class="fas fa-trash"></i> Hapus
                        </button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div> <!-- /.card-body -->
      </div> <!-- /.card -->
    </div> <!-- /.container-fluid -->
  </section>
</div>
@endsection
