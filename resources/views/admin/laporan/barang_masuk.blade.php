@extends('layouts.layout')
@section('title', 'Laporan Barang Masuk')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h3>Laporan Barang Masuk</h3>
            <p class="text-muted">Lihat riwayat dan analisis barang masuk</p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            {{-- SUMMARY --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Total Transaksi</h6>
                            <h4>{{ $totalTransaksi }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Total Item Masuk</h6>
                            <h4>{{ $totalItem }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Jenis Barang</h6>
                            <h4>{{ $jenisBarang }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <form method="GET" action="{{ route('laporan.barang.masuk') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ request('tanggal') }}">
                    </div>

                    <div class="col-md-4">
                        <input type="month" name="bulan" class="form-control"
                            value="{{ request('bulan') }}">
                    </div>

                    <div class="col-md-4">
                        <button class="btn btn-primary">Filter</button>
                        <a href="{{ route('laporan.barang.masuk') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- TABLE --}}
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h5>Riwayat Transaksi</h5>
                    <div class="ml-auto">
                        <a href="{{ route('laporan.masuk.pdf', request()->query()) }}"class="btn btn-danger">
                            <i class="fas fa-file-pdf"></i> PDF
                        </a>
                        <a href="{{ route('laporan.masuk.csv', request()->query()) }}"class="btn btn-success">
                            <i class="fas fa-file-csv"></i> CSV
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="text-center">
                            <tr>
                                <th>Tanggal</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Vendor</th>
                                <th>Jumlah</th>
                                <th>Harga Beli</th>
                                <th>Total</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($laporan as $row)
                                <tr>
                                    <td>{{ $row->tanggal_masuk }}</td>
                                    <td>{{ $row->kode_barang }}</td>
                                    <td>{{ $row->nama_barang }}</td>
                                    <td>{{ $row->nama_vendor }}</td>
                                    <td class="text-center">{{ $row->jumlah }}</td>
                                    <td>Rp {{ number_format($row->harga_beli, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                                    <td>{{ $row->user_input }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        Tidak ada data transaksi barang masuk
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
