<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan PDF</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        h1 {
            text-align: center;
        }
        h2 {
            text-align: center;
        }
        .footer {
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <h1>Laporan Penjualan</h1>
    <h2>Ika Salon</h2>
    <table>
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Nama Menu</th>
                <th>Harga</th>
                <th>Tanggal Transaksi</th>
                <th>Jenis</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporan as $item)
            <tr>
                <td>{{ $item->id_transaksi }}</td>
                <td>{{ $item->nm_menu }}</td>
                <td>{{ number_format($item->harga, 2) }}</td>
                <td>{{ $item->tanggal_transaksi }}</td>
                <td>{{ $item->jenis }}</td>
                <td>{{ $item->keterangan }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right"><strong>Total Penjualan:</strong></td>
                <td><strong>{{ number_format($totalHarga, 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>
    <div class="footer">
        <p>Printed by: {{ $user->name }}</p>
        <p>Date: {{ now()->format('d-m-Y H:i:s') }}</p>
    </div>
</body>
</html>
