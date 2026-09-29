<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Barang Keluar</title>
    <style>
        /* Reset dan Font Dasar */
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Helper Classes */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .mb-20 { margin-bottom: 20px; }

        /* Header / Kop */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header-table td { border: none; } /* Pastikan header tidak bergaris */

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

        /* Info Transaksi (Tanggal, Tujuan, dll) */
        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }
        .info-table td {
            padding: 3px 0;
            border: none; /* Hilangkan border default */
            vertical-align: top;
        }
        .label {
            width: 120px;
            font-weight: bold;
        }

        /* Tabel Data Barang (Utama) */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 8px;
        }
        .data-table th {
            background-color: #2c3e50; /* Warna Biru Gelap Professional */
            color: white;
            text-transform: uppercase;
            font-size: 11px;
        }
        .data-table tr:nth-child(even) {
            background-color: #f9f9f9; /* Zebra striping tipis */
        }

        /* Area Tanda Tangan */
        .signature-table {
            width: 100%;
            margin-top: 30px;
            border: none;
        }
        .signature-table td {
            border: none;
            text-align: center;
            vertical-align: top;
            width: 33%; /* Bagi 3 kolom atau sesuaikan */
        }
        .sign-space {
            height: 70px; /* Ruang untuk tanda tangan */
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td width="80">
                <img src="{{ public_path('images/logo128.png') }}" width="70" alt="Logo">
            </td>
            <td>
                <h1 class="company-name">IKA SALON</h1>
                <p class="subtitle">Villa Gading Harapan Blok AM 11 No. 32, Kel. Kebalen, Kec. Babelan, Bekasi</p>
            </td>
            <td class="text-right" style="vertical-align: bottom;">
                <h2 style="margin:0; font-size:18px; color:#555;">NOTA BARANG KELUAR</h2>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td class="label">Tanggal Keluar</td>
            <td>: {{ \Carbon\Carbon::parse($data->tanggal_keluar)->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Tujuan</td>
            <td>: {{ $data->tujuan }}</td>
        </tr>
        <tr>
            <td class="label">Petugas Input</td>
            <td>: {{ $data->nama_user }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th>Nama Barang</th>
                <th width="15%" class="text-center">Jumlah</th>
                <th width="30%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($detail as $d)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td>{{ $d->nama_barang }}</td>
                <td class="text-center text-bold">{{ $d->jumlah }}</td>
                <td>{{ $d->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
            
            @if(count($detail) == 0)
            <tr>
                <td colspan="4" class="text-center" style="padding: 20px;">Tidak ada data barang</td>
            </tr>
            @endif
        </tbody>
    </table>

    <table class="signature-table">
        <tr>
            <td>
                Mengetahui,<br>
                <strong>Manajer / Pemilik</strong>
                <div class="sign-space"></div>
                ( .................................... )
            </td>
            <td>
                </td>
            <td>
                Dibuat Oleh,<br>
                <strong>Petugas Logistik</strong>
                <div class="sign-space"></div>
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