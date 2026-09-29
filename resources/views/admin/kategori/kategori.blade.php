@extends('layouts.layout')
@section('title', 'Kategori')
@section('content')
<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <h4>Data Kategori</h4>
            <p class="text-muted">Kelola kategori barang</p>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- Info -->
            <div class="col-md-3">
              <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                  <div class="mr-3 text-primary">
                    <i class="fas fa-tags fa-2x"></i>
                  </div>
                  <div>
                    <small class="text-muted">Total Kategori</small>
                    <h4 class="mb-0">{{ $kategori->count() }}</h4>
                  </div>
                </div>
              </div>
            </div>

            <!-- Tabel -->
            <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>Daftar Kategori</h6>
                <button class="btn btn-primary btn-sm ml-auto" data-toggle="modal" data-target="#modalTambahKategori">
                <i class="fas fa-plus"></i> Tambah Kategori
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse ($kategori as $k)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $k->nama_kategori }}</td>
                        <td>{{ $k->keterangan ?? '-' }}</td>
                        <td>
                        <button class="btn btn-warning btn-sm btn-edit"
                            data-id="{{ $k->id }}"
                            data-nama="{{ $k->nama_kategori }}"
                            data-keterangan="{{ $k->keterangan }}">
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <form action="{{ route('kategori.destroy',$k->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus kategori?')">
                            <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                        Data kategori tidak ada
                        </td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
            </div>
            </div>

        </div>
    </section>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambahKategori">
  <div class="modal-dialog">
    <form action="{{ route('kategori.store') }}" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5>Tambah Kategori</h5>
          <button class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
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

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEditKategori">
  <div class="modal-dialog">
    <form id="formEditKategori" method="POST">
      @csrf
      @method('PUT')

      <div class="modal-content">
        <div class="modal-header">
          <h5>Edit Kategori</h5>
          <button class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" id="edit_nama" class="form-control">
          </div>

          <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" id="edit_keterangan" class="form-control"></textarea>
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

  $('#formEditKategori').attr('action', '/kategori/' + id);
  $('#edit_nama').val($(this).data('nama'));
  $('#edit_keterangan').val($(this).data('keterangan'));

  $('#modalEditKategori').modal('show');
});
</script>
@endsection
