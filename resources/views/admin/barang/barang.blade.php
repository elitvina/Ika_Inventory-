@extends('layouts.layout')
@section('title', 'Barang')
@section('content')
<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <h4>Daftar Barang</h4>
            <p class="text-muted">Kelola dan pantau semua barang dalam persediaan</p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- INFO BOX -->
            <div class="row mb-3">

                <!-- Total Barang -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3 text-primary">
                                <i class="fas fa-box fa-2x"></i>
                            </div>
                            <div>
                                <small class="text-muted">Total Barang</small>
                                <h4 class="mb-0">{{ $barang->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stok Rendah -->
                <div class="col-md-3 ">                  
                    <div class="card shadow-sm border-success">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3 text-warning">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div>
                                <small class="text-muted">Stok Rendah</small>
                                <h4 class="mb-0">
                                    {{ $barang->filter(function ($b) {
                                        return $b->stok > 0 && $b->stok <= $b->stok_minimal;
                                    })->count() }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stok Habis -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3 text-danger">
                                <i class="fas fa-times-circle fa-2x"></i>
                            </div>
                            <div>
                                <small class="text-muted">Stok Habis</small>
                                <h4 class="mb-0">{{ $barang->where('stok',0)->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Nilai -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3 text-success">
                                <i class="fas fa-money-bill-wave fa-2x"></i>
                            </div>
                            <div>
                                <small class="text-muted">Total Nilai</small>
                                <h4 class="mb-0">
                                    Rp {{ number_format($barang->sum(fn($b) => $b->stok * $b->harga),0,',','.') }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


          <!-- TABLE -->
          <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                  <h6>Daftar Barang</h6>
                  <button class="btn btn-primary btn-sm ml-auto" data-toggle="modal" data-target="#modalTambahBarang">
                  <i class="fas fa-plus"></i> Tambah Barang
                  </button>
              </div>

              <div class="card-body">
                  <div class="table-responsive">
                      <table class="table table-bordered table-hover">
                          <thead class="bg-light text-center">
                              <tr>
                                  <th>No</th>
                                  <th>Nama Barang</th>
                                  <th>Kategori</th>
                                  <th>Jumlah</th>
                                  <th>Minimum</th>
                                  <th>Harga</th>
                                  <th>Total Nilai</th>
                                  <th>Status</th>
                                  <th width="12%">Aksi</th>
                              </tr>
                          </thead>

                          <tbody>
                          @forelse ($barang as $b)
                          <tr>
                              <td>{{ $loop->iteration }}</td>
                              <td>{{ $b->nama_barang }}</td>
                              <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
                              <td>{{ $b->stok }} {{ $b->satuan }}</td>
                              <td>{{$b->stok_minimal}}</td>
                              <td>Rp {{ number_format($b->harga,0,',','.') }}</td>
                              <td>
                              Rp {{ number_format($b->stok * $b->harga,0,',','.') }}
                              </td>
                              <td>
                              @if($b->stok == 0)
                                  <span class="badge badge-danger">Habis</span>
                              @elseif($b->stok <= $b->stok_minimal)
                                  <span class="badge badge-warning">Rendah</span>
                              @else
                                  <span class="badge badge-success">Normal</span>
                              @endif
                              </td>
                              <td>
                                  <button class="btn btn-warning btn-sm btn-edit"
                                      data-id="{{ $b->id }}"
                                      data-nama="{{ $b->nama_barang }}"
                                      data-stok="{{ $b->stok }}"
                                      data-stok-minimal="{{ $b->stok_minimal }}"
                                      data-satuan="{{ $b->satuan }}"
                                      data-harga="{{ $b->harga }}"
                                      data-kategori="{{ $b->kategori_id }}">
                                      <i class="fas fa-edit"></i> Edit
                                  </button>

                                  <form action="{{ route('barang.destroy',$b->id) }}"
                                      method="POST" class="d-inline">
                                      @csrf @method('DELETE')
                                      <button class="btn btn-danger btn-sm"
                                      onclick="return confirm('Hapus barang?')">
                                      <i class="fas fa-trash"></i> Hapus
                                      </button>
                                  </form>
                              </td>
                          </tr>
                          @empty
                          <tr>
                              <td colspan="8" class="text-center text-muted">
                              Data barang tidak ada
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

<!-- Modal Tambah Barang -->
<div class="modal fade" id="modalTambahBarang">
  <div class="modal-dialog">
    <form action="{{ route('barang.store') }}" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5>Tambah Barang</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
              <option value="">-- Pilih Kategori --</option>
              @foreach($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
          </div>
          <div class="form-group">
              <label>Stok Minimal</label>
              <input type="number" name="stok_minimal"
                    class="form-control"
                    value="5"
                    min="0"
                    required>
              <small class="text-muted">
                  Digunakan untuk menentukan status stok rendah
              </small>
          </div>

          <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Barang -->
<div class="modal fade" id="modalEditBarang">
  <div class="modal-dialog">
    <form id="formEditBarang" method="POST">
      @csrf
      @method('PUT')

      <div class="modal-content">
        <div class="modal-header">
          <h5>Edit Barang</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" id="edit_nama" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" id="edit_kategori" class="form-control" required>
              @foreach($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" id="edit_satuan" class="form-control">
          </div>

          <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" id="edit_stok" class="form-control">
          </div>
          <div class="form-group">
              <label>Stok Minimal</label>
              <input type="number" name="stok_minimal"
                    id="edit_stok_minimal"
                    class="form-control"
                    min="0">
          </div>

          <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" id="edit_harga" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button class="btn btn-warning">Update</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
$('.btn-edit').click(function () {
    let id = $(this).data('id');

    $('#formEditBarang').attr('action', '/barang/' + id);
    $('#edit_nama').val($(this).data('nama'));
    $('#edit_satuan').val($(this).data('satuan'));
    $('#edit_stok').val($(this).data('stok'));
    $('#edit_stok_minimal').val($(this).data('stok-minimal'));
    $('#edit_harga').val($(this).data('harga'));
    $('#edit_kategori').val($(this).data('kategori'));

    $('#modalEditBarang').modal('show');
});
</script>

@endsection
