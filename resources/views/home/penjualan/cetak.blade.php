<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Penjualan - {{ $penjualan->no_nota }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }

        .container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            max-width: 450px;
            margin: auto;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
        }

        h2,
        h3 {
            text-align: center;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table td {
            padding: 5px;
        }

        .total {
            font-weight: bold;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            margin: 10px 0;
        }

        .btn-print {
            display: block;
            width: 100%;
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-print:hover {
            background-color: #218838;
        }

        @media print {
            .btn-print {
                display: none;
            }

            body {
                background: white;
            }
        }
    </style>
</head>

<body>

    <div class="container" id="struk">
        <h2><strong>TOKO ATK</strong></h2>
        <h3>Struk Penjualan</h3>
        <hr>

        <table>
            <tr>
                <td>No. Nota</td>
                <td>:</td>
                <td>{{ $penjualan->no_nota }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($penjualan->tgl)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td>:</td>
                <td>{{ $penjualan->pelanggan->nama_pelanggan ?? '-' }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td>:</td>
                <td>{{ $penjualan->kasir->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>:</td>
                <td>{{ ucfirst($penjualan->status) }}</td>
            </tr>
        </table>

        <hr>

        <table>
            <tr>
                <td><strong>Barang</strong></td>
                <td><strong>Jumlah</strong></td>
                <td><strong>Harga (Rp)</strong></td>
                <td><strong>Subtotal (Rp)</strong></td>
            </tr>
            @forelse ($penjualan->detailPenjualan as $detail)
                <tr>
                    <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $detail->jumlah }}</td>
                    <td>{{ number_format($detail->harga, 0, ',', '.') }}</td>
                    <td>{{ number_format($detail->jumlah * $detail->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada detail penjualan</td>
                </tr>
            @endforelse
        </table>

        <hr>

        <table>
            <tr>
                <td>Total</td>
                <td>:</td>
                <td>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Bayar</td>
                <td>:</td>
                <td>Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembalian</td> <!-- Menampilkan Kembalian -->
                <td>:</td>
                <td>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</td>
            </tr>
        </table>

        <p style="text-align:center; margin-top:15px;">
            Terima kasih telah berbelanja di <strong>TOKO ATK</strong><br>
            Semoga hari Anda menyenangkan!
        </p>

        <button class="btn-print" onclick="window.print()">🖨️ Cetak Struk</button>
    </div>

</body>

</html>
