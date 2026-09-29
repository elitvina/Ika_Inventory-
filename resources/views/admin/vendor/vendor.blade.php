@extends('layouts.layout')
@section('title', 'Vendor')
@section('content')
<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <h4 class="mb-1">Data Vendor</h4>
            <p class="text-muted">Kelola data supplier / vendor</p>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <!-- Info Box -->
            <div class="row mb-3">
                <!-- Total Vendor -->
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3 text-primary">
                                <i class="fas fa-truck fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-muted">Total Vendor</h6>
                                <h3 class="mb-0">{{ $vendors->count() }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vendor Aktif -->
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3 text-success">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-muted">Vendor Aktif</h6>
                                <h3 class="mb-0">
                                    {{ $vendors->where('status','active')->count() ?? $vendors->count() }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vendor Tidak Aktif -->
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3 text-secondary">
                                <i class="fas fa-times-circle fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-muted">Vendor Tidak Aktif</h6>
                                <h3 class="mb-0">
                                    {{ $vendors->where('status','nonaktif')->count() ?? 0 }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Data Vendor -->
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6>Daftar Vendor</h6>
                    <button class="btn btn-primary btn-sm ml-auto" data-toggle="modal" data-target="#modalTambahVendor">
                        <i class="fas fa-plus"></i> Tambah Vendor
                    </button>
                </div>

                <div class="card-body">
                    <!-- Search -->
                    <div class="mb-3">
                        <input type="text" id="searchVendor" class="form-control"
                            placeholder="Cari vendor...">
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Vendor</th>
                                    <th>Telepon</th>
                                    <th>Alamat</th>
                                    <th>Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="vendorTable">
                                @forelse ($vendors as $vendor)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $vendor->nama_vendor }}</td>
                                        <td>{{ $vendor->telepon ?? '-' }}</td>
                                        <td>{{ $vendor->alamat ?? '-' }}</td>
                                        <td class="text-center">
                                            @if($vendor->status == 'active')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Non-Aktif</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <button 
                                                class="btn btn-warning btn-sm btn-edit"
                                                data-id="{{ $vendor->id }}"
                                                data-nama="{{ $vendor->nama_vendor }}"
                                                data-telepon="{{ $vendor->telepon }}"
                                                data-alamat="{{ $vendor->alamat }}"
                                                data-status="{{ $vendor->status }}">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>

                                            <form action="{{ route('vendor.destroy', $vendor->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus vendor ini?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            Data vendor belum tersedia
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

<!-- Modal Tambah Vendor -->
<div class="modal fade" id="modalTambahVendor" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('vendor.store') }}" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Vendor</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label>Nama Vendor</label>
            <input type="text" name="nama_vendor" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control">
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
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
<!-- Modal Edit Vendor -->
<div class="modal fade" id="modalEditVendor" tabindex="-1">
  <div class="modal-dialog">
    <form id="formEditVendor" method="POST">
      @csrf
      @method('PUT')

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Vendor</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label>Nama Vendor</label>
            <input type="text" name="nama_vendor" id="edit_nama_vendor" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Telepon</label>
            <input type="text" name="telepon" id="edit_telepon" class="form-control">
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" id="edit_alamat" class="form-control"></textarea>
          </div>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" id="edit_status" class="form-control">
                <option value="active">Aktif</option>
                <option value="inactive">Non-Aktif</option>
            </select>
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

    $('#formEditVendor').attr('action', '/vendor/' + id);
    $('#edit_nama_vendor').val($(this).data('nama'));
    $('#edit_telepon').val($(this).data('telepon'));
    $('#edit_alamat').val($(this).data('alamat'));
    $('#edit_status').val($(this).data('status'));

    $('#modalEditVendor').modal('show');
});
</script>

<!-- Simple Search -->
<script>
document.getElementById('searchVendor').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    document.querySelectorAll('#vendorTable tr').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(value)
            ? '' : 'none';
    });
});
</script>
@endsection
