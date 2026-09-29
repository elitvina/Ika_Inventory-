@extends('layouts.layout')
@section('title', 'Barang Keluar')
@section('content')
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <h4>Barang Keluar</h4>
            <p class="text-muted">Catat pengeluaran barang dari persediaan</p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Main content -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header text-danger text-center"><strong>Form Barang Keluar</strong></div>

                        <form action="{{ route('barang-keluar.store') }}" method="POST">
                        @csrf
                            <div class="card-body">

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
                                    <label>Jumlah Keluar</label>
                                    <input type="number" name="jumlah" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Tujuan</label>
                                    <input type="text" name="tujuan" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Catatan</label>
                                    <textarea name="keterangan" class="form-control" rows="3"></textarea>
                                </div>
                                <button class="btn btn-danger btn-block">
                                Simpan Barang Keluar
                                </button>
                            </div>
                        </form>
                    </div>
                 </div>
                 <div class="col-md-8">
                <!--Daftar Barang Keluar-->
                <div class="card">
                    <div class="card-header"><strong>Riwayat Barang Keluar</strong></div>

                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Tujuan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse($riwayat as $r)
                                    <tr>
                                        <td>{{ $r->tanggal_keluar }}</td>
                                        <td>{{ $r->detail->first()->barang->nama_barang }}</td>
                                        <td>{{ $r->detail->first()->jumlah }}</td>
                                        <td>{{ $r->tujuan }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('barangkeluar.nota', $r->id) }}"
                                            target="_blank"
                                            class="btn btn-sm btn-info">
                                                <i class="fas fa-file-download"></i>
                                                Nota
                                            </a>

                                            <form action="{{ route('barangkeluar.destroy', $r->id) }}"
                                                method="POST"
                                                style="display:inline"
                                                onsubmit="return confirm('Yakin hapus transaksi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            Belum ada transaksi barang keluar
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
    </section>
</div>
@endsection
