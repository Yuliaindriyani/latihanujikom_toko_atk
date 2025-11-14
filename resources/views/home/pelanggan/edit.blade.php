@extends('layouts.master')
@section('title', 'Edit Pelanggan')
@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h2>Edit Data Pelanggan</h2>
            <a class="btn btn-secondary" href="{{ route('pelanggan.index') }}">Kembali</a>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- Error Semua -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header bg-warning text-white">
                    Edit Pelanggan
                </div>
                <div class="card-body">
                    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_pelanggan">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                                class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}">
                            @error('nama_pelanggan')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="no_telp">Nomor Telepon</label>
                            <input type="text" name="no_telp" id="no_telp"
                                class="form-control @error('no_telp') is-invalid @enderror"
                                value="{{ old('no_telp', $pelanggan->no_telp) }}">
                            @error('no_telp')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="alamat">Alamat</label>
                            <textarea name="alamat" id="alamat"
                                class="form-control @error('alamat') is-invalid @enderror"
                                rows="3">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                            @error('alamat')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-warning">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
