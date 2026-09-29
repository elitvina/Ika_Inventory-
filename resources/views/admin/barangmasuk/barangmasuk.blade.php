@extends('layouts.layout')
@section('title', 'Barang Masuk')
@section('content')
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <h4>Barang Masuk</h4>
            <p class="text-muted">Catat penerimaan barang ke dalam persediaan</p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">

                <!-- Main content -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header text-primary text-center"><strong>Form Barang Masuk</strong></div>
                        <form action="{{ route('barang-masuk.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Vendor</label>
                                    <select name="vendor_id" class="form-control" required>
                                        <option value="">-- Pilih Vendor --</option>
                                        @foreach($vendor as $v)
                                        <option value="{{ $v->id }}">{{ $v->nama_vendor }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Barang</label>
                                    <select name="barang_id" class="form-control" required>
                                        @foreach($barang as $b)
                                        <option value="{{ $b->id }}">
                                            {{ $b->nama_barang }} (stok: {{ $b->stok }})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jumlah Masuk</label>
                                    <input type="number" name="jumlah" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Harga Beli</label>
                                    <input type="number" name="harga_beli" class="form-control" required>
                                </div>

                                <button class="btn btn-primary btn-block">
                                Simpan Barang Masuk
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header"><strong>Riwayat Barang Masuk</strong></div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Vendor</th>
                                            <th>Barang</th>
                                            <th>Jumlah</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($riwayat as $r)
                                        <tr>
                                            <td>{{ $r->tanggal_masuk }}</td>
                                            <td>{{ $r->vendor->nama_vendor }}</td>
                                            <td>{{ $r->detail->first()->barang->nama_barang }}</td>
                                            <td>{{ $r->detail->first()->jumlah }}</td>
                                            <td class="text-center">
                                                {{-- Upload Bukti --}}
                                                <form action="{{ route('barangmasuk.uploadBukti', $r->id) }}"
                                                    method="POST"
                                                    enctype="multipart/form-data"
                                                    style="margin-bottom:5px;">
                                                    @csrf
                                                    <input type="file" name="file_bukti" required class="form-control form-control-sm">
                                                    <button class="btn btn-sm btn-warning mt-1">
                                                        Upload Bukti
                                                    </button>
                                                </form>

                                                {{-- Lihat File --}}
                                                @if($r->file_bukti)
                                                    <a href="{{ asset('storage/'.$r->file_bukti) }}"
                                                    target="_blank"
                                                    class="btn btn-sm btn-success mb-1">
                                                    Lihat File
                                                    </a>
                                                @endif

                                                {{-- Hapus --}}
                                                <form action="{{ route('barangmasuk.destroy', $r->id) }}"
                                                    method="POST"
                                                    style="display:inline"
                                                    onsubmit="return confirm('Yakin hapus transaksi ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">
                                                Belum ada transaksi barang masuk
                                            </td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection