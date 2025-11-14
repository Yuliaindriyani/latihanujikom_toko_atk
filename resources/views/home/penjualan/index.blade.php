@extends('layouts.master')

@section('content')

<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h2 class="m-0">Data Penjualan</h2>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Penjualan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /Header -->

    <section class="content">
        <div class="container-fluid">

            {{-- Alert sukses --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title m-0">Daftar Penjualan</h3>
                    <a href="{{ route('penjualan.create') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-plus"></i> Tambah Penjualan
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="bg-light text-center">
                            <tr>
                                <th>No</th>
                                <th>No Nota</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Total (Rp)</th>
                                <th>Bayar (Rp)</th>
                                <th>Diskon (%)</th>
                                <th>Kembalian (Rp)</th>
                                <th>Kasir</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penjualan as $index => $p)
                                <tr class="text-center">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $p->no_nota ?? '-' }}</td>

                                    {{-- Nama Pelanggan --}}
                                    <td>{{ $p->pelanggan->nama_pelanggan ?? '-' }}</td>

                                    {{-- Format Tanggal --}}
                                    <td>{{ $p->tgl ? \Carbon\Carbon::parse($p->tgl)->format('d-m-Y') : '-' }}</td>

                                    {{-- Barang yang dibeli --}}
                                    <td class="text-left">
                                        @if (isset($p->detailPenjualan) && $p->detailPenjualan->isNotEmpty())
                                            <ul class="pl-3 mb-0">
                                                @foreach ($p->detailPenjualan as $detail)
                                                    <li>
                                                        {{ $detail->barang->nama_barang ?? '-' }} ({{ $detail->jumlah }}x)
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-muted">Tidak ada barang</span>
                                        @endif
                                    </td>

                                    {{-- Total --}}
                                    <td>{{ number_format($p->total ?? 0, 0, ',', '.') }}</td>

                                    {{-- Bayar --}}
                                    <td>{{ number_format($p->bayar ?? 0, 0, ',', '.') }}</td>

                                    {{-- Diskon --}}
                                    <td>{{ $p->diskon ?? 0 }}</td>

                                    {{-- Kembalian --}}
                                    <td>{{ number_format($p->kembalian ?? 0, 0, ',', '.') }}</td>

                                    {{-- Kasir --}}
                                    <td>{{ $p->kasir->nama ?? '-' }}</td>

                                    {{-- Status --}}
                                    <td>
                                        @php
                                            $status = strtolower($p->status ?? 'unknown');
                                            $badge = match ($status) {
                                                'lunas' => 'badge-success',
                                                'belum lunas' => 'badge-warning',
                                                default => 'badge-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badge }}">{{ ucfirst($status) }}</span>
                                    </td>

                                    {{-- Tombol Aksi --}}
                                    <td>
                                        <a href="{{ route('penjualan.edit', $p->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('penjualan.destroy', $p->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                        <a href="{{ route('penjualan.cetak', $p->id) }}" class="btn btn-info btn-sm" target="_blank" title="Cetak Struk">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted">Belum ada data penjualan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center mt-3">
                    {{ $penjualan->links() }}
                </div>

                <div class="card-footer text-center text-muted">
                    Total Data: {{ $penjualan->count() }}
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
