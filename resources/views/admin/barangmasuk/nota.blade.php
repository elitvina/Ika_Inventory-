<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Barang Masuk</title>
    <style>
        /* Global Styling */
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }

        /* Helper Classes */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .w-100 { width: 100%; }
        
        /* Layout Tables (Header, Info, Ttd) - Tanpa Garis */
        .layout-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .layout-table td {
            border: none;
            vertical-align: top;
            padding: 2px 0;
        }

        /* Header Specific */
        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #27ae60;
            margin: 0;
        }
        .nota-title {
            font-size: 22px;
            font-weight: bold;
            color: #27ae60; /* Warna Hijau melambangkan 'Masuk' */
            text-transform: uppercase;
            margin: 0;
        }
        p.subtitle {
            margin: 5px 0 0;
            font-size: 11px;
            color: #27ae60;
        }

        /* Info Labels */
        .label {
            width: 100px;
            font-weight: bold;
            color: #555;
        }

        /* Data Table (List Barang) */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .data-table th {
            background-color: #2c3e50; /* Header Gelap */
            color: white;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        .data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        /* Footer Table styling */
        .table-footer {
            background-color: #e8f5e9; /* Hijau muda tipis */
            font-weight: bold;
        }

        /* Signature Area */
        .signature-space {
            height: 80px;
        }
    </style>
</head>
<body>

    <table class="layout-table" style="border-bottom: 2px solid #27ae60; padding-bottom: 10px;">
        <tr>
            <td width="80">
                <img src="{{ public_path('images/logo128.png') }}" width="70" alt="Logo">
            </td>
            <td>
                <h1 class="company-name">IKA SALON</h1>
                <p class="subtitle">Villa Gading Harapan Blok AM 11 No. 32, Kel. Kebalen, Kec. Babelan, Bekasi</p>
            </td>
            <td class="text-right" style="vertical-align: bottom;">
                <h2 style="margin:0; font-size:18px; color:#555">NOTA BARANG MASUK</h2>
                
            </td>
        </tr>
    </table>

    <table class="layout-table">
        <tr>
            <td width="60%">
                <table style="width: 100%;">
                    <tr>
                        <td class="label">Vendor</td>
                        <td>: <strong>{{ $data->nama_vendor }}</strong></td>
                    </tr>
                    <tr>
                        <td class="label">Petugas</td>
                        <td>: {{ $data->nama_user }}</td>
                    </tr>
                </table>
            </td>
            <td width="40%">
                <table style="width: 100%;">
                    <tr>
                        <td class="label">Tanggal</td>
                        <td>: {{ \Carbon\Carbon::parse($data->tanggal_masuk)->format('d F Y') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th>Nama Barang</th>
                <th width="10%" class="text-center">Jml</th>
                <th width="20%" class="text-right">Harga Satuan</th>
                <th width="20%" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; $grand = 0; @endphp
            @foreach($detail as $d)
            @php 
                $total = $d->jumlah * $d->harga_beli; 
                $grand += $total; 
            @endphp
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td>{{ $d->nama_barang }}</td>
                <td class="text-center">{{ $d->jumlah }}</td>
                <td class="text-right">Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="table-footer">
                <td colspan="4" class="text-right">TOTAL PEMBELIAN</td>
                <td class="text-right">Rp {{ number_format($grand, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="layout-table" style="margin-top: 30px;">
        <tr>
            <td class="text-center" width="33%">
                Diserahkan Oleh,<br>
                <small>(Vendor)</small>
                <div class="signature-space"></div>
                ( {{ $data->nama_vendor }} )
            </td>
            <td width="33%"></td>
            <td class="text-center" width="33%">
                Diterima Oleh,<br>
                <small>(Admin Gudang)</small>
                <div class="signature-space"></div>
                ( {{ $data->nama_user }} )
            </td>
        </tr>
    </table>
    <div class="footer">
        <table style="width: 100%; border:none;">
            <tr>
                <td style="border:none; text-align:left;">
                    <em>Dicetak otomatis oleh sistem.</em>
                </td>
                <td style="border:none; text-align:right;">
                    Dicetak oleh: <strong>{{ auth()->user()->name }}</strong> | 
                    Tanggal: {{ now()->format('d-m-Y H:i:s') }}
                </td>
            </tr>
        </table>
    </div>
</body>
</html>