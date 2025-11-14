@extends('layouts.master')
@section('title', 'Edit Barang')
@section('content')

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>Halaman Edit Data Barang</h3>
                            <a class="btn btn-info" href="{{ route('barang.index') }}">Kembali</a>
                        </div>
                        <div class="card-body">
                            <!-- Form Edit Barang -->
                            <form action="{{ route('barang.update', $barang->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('PUT') <!-- Method spoofing untuk PUT -->

                                <!-- Photo -->
                                <div class="mb-3">
                                    @if (isset($barang->photo) && !empty($barang->photo))
                                        <img src="{{ url('storage/'.$barang->photo) }}" alt="" class="rounded"
                                             style="width: 100%; max-width: 100px; height: auto;">
                                    @else
                                        <img src="{{ url('image/nophoto.jpg') }}" alt="" class="rounded"
                                             style="width: 100%; max-width: 100px; height: auto;">
                                    @endif
                                    <label for="photo" class="form-label">Photo</label>
                                    <input type="file" class="form-control" name="photo" id="photo" />
                                    @error('photo')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Nama Barang -->
                                <div class="mb-3">
                                    <label for="nama_barang" class="form-label">Nama Barang</label>
                                    <input type="text" class="form-control" name="nama_barang" id="nama_barang"
                                           value="{{ old('nama_barang', $barang->nama_barang) }}" />
                                    @error('nama_barang')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Harga -->
                                <div class="mb-3">
                                    <label for="harga" class="form-label">Harga</label>
                                    <input type="number" class="form-control" name="harga" id="harga"
                                           value="{{ old('harga', $barang->harga) }}" />
                                    @error('harga')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Satuan -->
                                <div class="mb-3">
                                    <label for="satuan" class="form-label">Satuan</label>
                                    <input type="text" class="form-control" name="satuan" id="satuan"
                                           value="{{ old('satuan', $barang->satuan) }}" />
                                    @error('satuan')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Stok -->
                                <div class="mb-3">
                                    <label for="stok" class="form-label">Stok</label>
                                    <input type="number" class="form-control" name="stok" id="stok"
                                           value="{{ old('stok', $barang->stok) }}" />
                                    @error('stok')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a class="btn btn-warning" href="{{ route('barang.index') }}">Kembali ke Index Barang</a>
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
