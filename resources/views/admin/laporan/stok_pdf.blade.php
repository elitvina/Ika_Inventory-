<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang Masuk - Ika Salon</title>
    <style>
        /* Mengatur font global agar lebih modern */
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #333;
        }

        /* Styling untuk Kop Surat / Header */
        .header-table {
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 2px solid #4CAF50; /* Garis hijau di bawah kop */
            padding-bottom: 10px;
        }
        .header-table td {
            border: none; /* Hilangkan border tabel di header */
            vertical-align: middle;
        }
        .logo-container {
            width: 100px; /* Lebar area logo */
            text-align: left;
        }
        .company-info {
            text-align: left;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #2E7D32; /* Warna hijau tua */
            margin: 0;
        }
        .report-title {
            font-size: 16px;
            font-weight: normal;
            margin: 5px 0 0 0;
            color: #555;
        }

        /* Styling Tabel Data */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        .data-table th {
            background-color: #4CAF50; /* Warna Header Tabel */
            color: white;
            text-align: left;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        /* Zebra Striping: Baris genap warnanya beda */
        .data-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        /* Hover effect (opsional, tidak terlihat di PDF tapi bagus utk preview) */
        .data-table tr:hover {
            background-color: #ddd;
        }
        
        /* Helper Classes */
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }

        /* Footer */
        .footer {
            margin-top: 30px;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="logo-container">
                <img src="{{ public_path('images/logo128.png') }}" alt="Logo" style="width: 80px; height: auto;">
            </td>
            <td class="company-info">
                <h1 class="company-name">IKA SALON</h1>
                <h2 class="report-title">Laporan Stok</h2>
                <div style="font-size: 11px; margin-top: 5px;">
                    </div>
            </td>
        </tr>
    </table>
    <table class="data-table">
        <thead >
            <tr >
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>                
                <th>Stok</th>                
                <th>Harga</th>
                <th>Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->kode_barang }}</td>
                <td>{{ $row->nama_barang }}</td>
                <td>{{ $row->nama_kategori }}</td>                
                <td align="center">{{ $row->stok }} {{ $row->satuan }}</td>
                <td>Rp {{ number_format($row->harga,0,',','.') }}</td>
                <td>Rp {{ number_format($row->total_nilai,0,',','.') }}</td>
            </tr>            
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">Total Nilai Persediaan</th>
                <th colspan="1">
                Rp {{ number_format($totalNilai ?? 0, 0, ',', '.') }}
                </th>
            </tr>
        </tfoot>
    </table>
    <div class="footer">
        <table style="width: 100%; border:none;">
            <tr>
                <td style="border:none; text-align:left;">
                    <em>Dicetak otomatis oleh sistem.</em>
                </td>
                <td style="border:none; text-align:right;">
                    Dicetak oleh: <strong>{{ $user->name }}</strong> | 
                    Tanggal: {{ now()->format('d-m-Y H:i:s') }}
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
