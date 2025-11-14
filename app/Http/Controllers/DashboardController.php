<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kasir;
use App\Models\Barang;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Pelanggan;


class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Recent Orders (produk ATK)
        $recentOrders = [
            (object)[
                'tracking_no' => 'ATK001',
                'product_name' => 'Pulpen Gel',
                'total_order' => 50,
                'status' => 'Approved',
                'status_color' => 'success',
                'total_amount' => 250000
            ],
            (object)[
                'tracking_no' => 'ATK002',
                'product_name' => 'Buku Tulis',
                'total_order' => 100,
                'status' => 'Pending',
                'status_color' => 'warning',
                'total_amount' => 500000
            ],
            (object)[
                'tracking_no' => 'ATK003',
                'product_name' => 'Stapler',
                'total_order' => 30,
                'status' => 'Rejected',
                'status_color' => 'danger',
                'total_amount' => 150000
            ],
            (object)[
                'tracking_no' => 'ATK004',
                'product_name' => 'Kertas HVS A4',
                'total_order' => 200,
                'status' => 'Approved',
                'status_color' => 'success',
                'total_amount' => 400000
            ]
        ];

        // Penjualan (Transaction History diganti nama)
        $penjualan = [
            (object)[
                'title' => 'Order #002434',
                'time' => 'Today, 2:00 AM',
                'amount' => '+ Rp 1,430,000',
                'percentage' => '78%',
                'icon' => 'gift',
                'icon_color' => 'success'
            ],
            (object)[
                'title' => 'Order #984947',
                'time' => '5 August, 1:45 PM',
                'amount' => '- Rp 302,000',
                'percentage' => '8%',
                'icon' => 'message-circle',
                'icon_color' => 'primary'
            ],
            (object)[
                'title' => 'Order #988784',
                'time' => '7 hours ago',
                'amount' => '- Rp 682,000',
                'percentage' => '16%',
                'icon' => 'settings',
                'icon_color' => 'danger'
            ]
        ];

        // Kirim semua data ke view
        return view('home.index', [
            'totalKasir' => Kasir::count(),
            'totalBarang' => Barang::count(),
            'totalPenjualan' => Penjualan::count(),
            'totalDetailPenjualan' => DetailPenjualan::count(),
            'totalPelanggan' => Pelanggan::count(),
            'recentOrders' => $recentOrders,
            'penjualan' => $penjualan
        ]);

         return view('dashboard');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
