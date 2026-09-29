@extends('layouts.layout')
@section('title', 'Laporan Stok')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h4>Laporan Stok</h4>
            <p class="text-muted">Lihat ringkasan dan status stok barang</p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            {{-- INFO BOX --}}
            <div class="row">
                <div class="col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Stok Normal</span>
                            <span class="info-box-number">{{ $normal }} item</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning"><i class="fas fa-exclamation"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Stok Rendah</span>
                            <span class="info-box-number">{{ $rendah }} item</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-danger"><i class="fas fa-times"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Stok Habis</span>
                            <span class="info-box-number">{{ $habis }} item</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-info"><i class="fas fa-sync"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Nilai Persediaan</span>
                            <span class="info-box-number">
                                Rp {{ number_format($totalNilai,0,',','.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h5>Daftar Ketersediaan Produk</h5>
                    <div class="ml-auto">
                        <a href="{{ route('laporan.stok.pdf') }}" class="btn btn-danger btn-sm mr-2">
                            <i class="fas fa-file-pdf"></i> PDF
                        </a>
                        <a href="{{ route('laporan.stok.csv') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-file-csv"></i> CSV
                        </a>
                    </div>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                <th>Total Nilai</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stok as $s)
                            <tr>
                                <td>{{ $s->kode_barang }}</td>
                                <td>{{ $s->nama_barang }}</td>
                                <td>{{ $s->nama_kategori }}</td>
                                <td>{{ $s->stok }} {{ $s->satuan }}</td>
                                <td>Rp {{ number_format($s->harga,0,',','.') }}</td>                                
                                <td>Rp {{ number_format($s->total_nilai,0,',','.') }}</td>
                                <td>
                                    @if($s->status_stok == 'Normal')
                                        <span class="badge badge-success">Normal</span>
                                    @elseif($s->status_stok == 'Rendah')
                                        <span class="badge badge-warning">Rendah</span>
                                    @else
                                        <span class="badge badge-danger">Habis</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Data stok tidak tersedia
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5">Total Nilai Persediaan</th>
                                <th colspan="1">
                                    Rp {{ number_format($totalNilai,0,',','.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
