@extends('layouts.master')
@section('content')

<div class="container-fluid px-4 py-3">
  <!-- [ Main Content ] start -->
  <div class="row g-3 align-items-stretch">

    <!-- === TOTAL CARDS SECTION === -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3">
      <!-- Total Kasir -->
      <div class="col">
        <a href="{{ route('kasir.index') }}" class="text-decoration-none">
          <div class="card h-100 shadow-sm border-0 text-center">
            <div class="card-body">
              <h6 class="text-muted mb-2">Total Kasir</h6>
              <h3 class="fw-bold text-primary">
                {{ $totalKasir }}
                <span class="badge bg-light-primary border border-primary ms-2">
                  <i class="ti ti-trending-up"></i>
                </span>
              </h3>
              <p class="text-secondary small mb-0">Jumlah kasir yang terdaftar</p>
            </div>
          </div>
        </a>
      </div>

      <!-- Total Barang -->
      <div class="col">
        <a href="{{ route('barang.index') }}" class="text-decoration-none">
          <div class="card h-100 shadow-sm border-0 text-center">
            <div class="card-body">
              <h6 class="text-muted mb-2">Total Barang</h6>
              <h3 class="fw-bold text-success">
                {{ $totalBarang }}
                <span class="badge bg-light-success border border-success ms-2">
                  <i class="ti ti-trending-up"></i>
                </span>
              </h3>
              <p class="text-secondary small mb-0">Jumlah semua barang tersedia</p>
            </div>
          </div>
        </a>
      </div>

      <!-- Total Pelanggan -->
      <div class="col">
        <a href="{{ route('pelanggan.index') }}" class="text-decoration-none">
          <div class="card h-100 shadow-sm border-0 text-center">
            <div class="card-body">
              <h6 class="text-muted mb-2">Total Pelanggan</h6>
              <h3 class="fw-bold text-info">
                {{ $totalPelanggan }}
                <span class="badge bg-light-info border border-info ms-2">
                  <i class="ti ti-trending-up"></i>
                </span>
              </h3>
              <p class="text-secondary small mb-0">Jumlah pelanggan terdaftar</p>
            </div>
          </div>
        </a>
      </div>

      <!-- Total Penjualan -->
      <div class="col">
        <a href="{{ route('penjualan.index') }}" class="text-decoration-none">
          <div class="card h-100 shadow-sm border-0 text-center">
            <div class="card-body">
              <h6 class="text-muted mb-2">Total Penjualan</h6>
              <h3 class="fw-bold text-warning">
                {{ $totalPenjualan }}
                <span class="badge bg-light-warning border border-warning ms-2">
                  <i class="ti ti-trending-up"></i>
                </span>
              </h3>
              <p class="text-secondary small mb-0">Jumlah penjualan yang tercatat</p>
            </div>
          </div>
        </a>
      </div>

      <!-- Total Detail Penjualan -->
      <div class="col">
        <a href="{{ route('detail_penjualan.index') }}" class="text-decoration-none">
          <div class="card h-100 shadow-sm border-0 text-center">
            <div class="card-body">
              <h6 class="text-muted mb-2">Total Detail Penjualan</h6>
              <h3 class="fw-bold text-danger">
                {{ $totalDetailPenjualan }}
                <span class="badge bg-light-danger border border-danger ms-2">
                  <i class="ti ti-trending-up"></i>
                </span>
              </h3>
              <p class="text-secondary small mb-0">Jumlah seluruh detail penjualan</p>
            </div>
          </div>
        </a>
      </div>
    </div>
    <!-- === END TOTAL CARDS SECTION === -->


    <!-- === CHARTS & REPORTS SECTION === -->
    <div class="row g-3 mt-3">
      <div class="col-md-12 col-xl-8">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0">Unique Visitor</h5>
              <ul class="nav nav-pills" id="chart-tab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="month-tab" data-bs-toggle="pill" data-bs-target="#month" type="button">Month</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="week-tab" data-bs-toggle="pill" data-bs-target="#week" type="button">Week</button>
                </li>
              </ul>
            </div>

            <div class="tab-content" id="chart-tab-content">
              <div class="tab-pane fade" id="month"><div id="visitor-chart-1"></div></div>
              <div class="tab-pane fade show active" id="week"><div id="visitor-chart"></div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-12 col-xl-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="mb-3">Income Overview</h5>
            <h6 class="text-muted">This Week Statistics</h6>
            <h3 class="fw-bold mb-3">$7,650</h3>
            <div id="income-overview-chart"></div>
          </div>
        </div>
      </div>
    </div>


    <!-- === RECENT ORDERS & ANALYTICS === -->
    <div class="row g-3 mt-3">
      <div class="col-md-12 col-xl-8">
        <div class="card tbl-card h-100">
          <div class="card-body">
            <h5 class="mb-3">Recent Orders</h5>
            <div class="table-responsive">
              <table class="table table-hover table-borderless mb-0 align-middle">
                <thead class="table-light">
                  <tr>
                    <th>Tracking No.</th>
                    <th>Product Name</th>
                    <th>Total Order</th>
                    <th>Status</th>
                    <th class="text-end">Total Amount</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($recentOrders as $order)
                  <tr>
                    <td><a href="#" class="text-muted">{{ $order->tracking_no }}</a></td>
                    <td>{{ $order->product_name }}</td>
                    <td>{{ $order->total_order }}</td>
                    <td>
                      <span class="d-flex align-items-center gap-2">
                        <i class="fas fa-circle text-{{ $order->status_color }} f-10"></i>{{ $order->status }}
                      </span>
                    </td>
                    <td class="text-end">${{ number_format($order->total_amount, 2) }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-12 col-xl-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="mb-3">Analytics Report</h5>
            <div class="list-group list-group-flush">
              <a href="#" class="list-group-item d-flex justify-content-between">
                Company Finance Growth <span class="fw-bold text-success">+45.14%</span>
              </a>
              <a href="#" class="list-group-item d-flex justify-content-between">
                Company Expenses Ratio <span class="fw-bold text-warning">0.58%</span>
              </a>
              <a href="#" class="list-group-item d-flex justify-content-between">
                Business Risk Cases <span class="fw-bold text-danger">Low</span>
              </a>
            </div>
            <div id="analytics-report-chart" class="mt-3"></div>
          </div>
        </div>
      </div>
    </div>

  </div>
  <!-- [ End Main Content ] -->
</div>

@endsection
