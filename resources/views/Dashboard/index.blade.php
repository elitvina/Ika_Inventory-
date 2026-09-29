@extends('layouts.layout')
@section('title', 'Dashboard')
@section('content')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-4">
          <div class="col-12">
            <div class="welcome-card">
              <div class="welcome-icon">
                <i class="fas fa-boxes"></i>
              </div>

              <div class="welcome-text">
                <h1>
                  Selamat Datang,
                  <span class="user-name">{{ Auth::user()->name }} !</span>
                </h1>
                <p>
                  Sistem Informasi Manajemen Persediaan Barang  
                  <br>
                  <strong>Ika Salon Hair & Beauty Spa</strong>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    @role('admin') 
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">

        {{-- INFO BOX --}}
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $totalBarang }}</h3>
                <p>Total Barang</p>
              </div>
              <div class="icon">
                <i class="fas fa-box"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3>Rp {{ number_format($totalNilaiStok ?? 0,0,',','.') }}</h3>
                <p>Total Nilai Stok</p>
              </div>
              <div class="icon">
                <i class="fas fa-coins"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{ $stokRendah }}</h3>
                <p>Stok Rendah</p>
              </div>
              <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>{{ $stokHabis }}</h3>
                <p>Stok Habis</p>
              </div>
              <div class="icon">
                <i class="fas fa-times-circle"></i>
              </div>
            </div>
          </div>
        </div>

        {{-- QUICK ACTION & PERINGATAN --}}
        <div class="row">
          <div class="col-md-4">
            <div class="card">
              <div class="card-header bg-light d-flex align-items-center">
                <i class="fas fa-bolt text-primary mr-2"></i>
                <h3 class="card-title mb-0">Quick Actions</h3>
              </div>
              <div class="card-body">
                <a href="{{ route('barang-masuk.index') }}" class="btn btn-success btn-block mb-2">
                  <i class="fas fa-arrow-down"></i> Barang Masuk
                </a>
                <a href="{{ route('barang-keluar.index') }}" class="btn btn-danger btn-block mb-2">
                  <i class="fas fa-arrow-up"></i> Barang Keluar
                </a>
                <a href="{{ route('barang.index') }}" class="btn btn-primary btn-block">
                  <i class="fas fa-boxes"></i> Data Barang
                </a>
              </div>
            </div>
          </div>

          <div class="col-md-8 d-flex">
            <div class="card h-90 w-100 border-left-warning">
              <div class="card-header bg-light d-flex align-items-center">
                <i class="fas fa-exclamation-triangle text-warning mr-2"></i>
                <h3 class="card-title mb-0">Peringatan Stok</h3>
              </div>
              <div class="card-body">
                @forelse($peringatanStok as $barang)
                  <div class="alert alert-warning">
                    <strong>{{ $barang->nama_barang }}</strong><br>
                    Stok tersisa: {{ $barang->stok }}
                  </div>
                @empty
                  <p class="text-muted">Tidak ada stok rendah</p>
                @endforelse
              </div>
            </div>
          </div>
        </div>
        
        {{-- TRANSAKSI & RINGKASAN --}}
        <div class="row">
          <div class="col-md-6 d-flex">
            <div class="card h-100 w-100 border-left-info">
              <div class="card-header bg-light d-flex align-items-center">
                <i class="fas fa-exchange-alt text-info mr-2"></i>
                <h3 class="card-title mb-0">Transaksi Terbaru</h3>
              </div>
              <div class="card-body">
                <p>
                  <i class="fas fa-arrow-down text-success mr-1"></i>
                  Barang Masuk: <strong>{{ $barangMasukTerbaru->count() }}</strong> transaksi
                </p>
                <p>
                  <i class="fas fa-arrow-up text-danger mr-1"></i>
                  Barang Keluar: <strong>{{ $barangKeluarTerbaru->count() }}</strong> transaksi
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-6 d-flex">
            <div class="card h-100 w-100 border-left-secondary">
              <div class="card-header bg-light d-flex align-items-center">
                <i class="fas fa-chart-pie text-success mr-2"></i>
                <h3 class="card-title mb-0">Ringkasan Sistem</h3>
              </div>
              <div class="card-body">
                <p><i class="fas fa-tags mr-1"></i> Jenis Barang: {{ App\Models\Kategori::count() }}</p>
                <p><i class="fas fa-users mr-1"></i> User Aktif: {{ \App\Models\User::count() }}</p>
                <p><i class="fas fa-truck mr-1"></i> Vendor Aktif: {{ \App\Models\Vendor::count() }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /.content -->
    @endrole

    @role('owner')
    <section class="content">
      <div class="container-fluid">

        {{-- INFO BOX --}}
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $totalBarang }}</h3>
                <p>Total Barang</p>
              </div>
              <div class="icon">
                <i class="fas fa-box"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3>Rp {{ number_format($totalNilaiStok ?? 0,0,',','.') }}</h3>
                <p>Total Nilai Stok</p>
              </div>
              <div class="icon">
                <i class="fas fa-coins"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{ $stokRendah }}</h3>
                <p>Stok Rendah</p>
              </div>
              <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>{{ $stokHabis }}</h3>
                <p>Stok Habis</p>
              </div>
              <div class="icon">
                <i class="fas fa-times-circle"></i>
              </div>
            </div>
          </div>
        </div>

        {{-- PERINGATAN STOK --}}
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Peringatan Stok</h3>
              </div>
              <div class="card-body">
                @forelse($peringatanStok as $barang)
                  <div class="alert alert-warning">
                    <strong>{{ $barang->nama_barang }}</strong><br>
                    Stok tersisa: {{ $barang->stok }}
                  </div>
                @empty
                  <p class="text-muted">Tidak ada stok rendah</p>
                @endforelse
              </div>
            </div>
          </div>
        </div>

        {{-- TRANSAKSI & RINGKASAN --}}
        <div class="row">
          <div class="col-md-6 d-flex">
            <div class="card w-100 h-100">
              <div class="card-header">
                <h3 class="card-title">Transaksi Terbaru</h3>
              </div>
              <div class="card-body">
                <p>Barang Masuk: <strong>{{ $barangMasukTerbaru->count() }}</strong> transaksi</p>
                <p>Barang Keluar: <strong>{{ $barangKeluarTerbaru->count() }}</strong> transaksi</p>
              </div>
            </div>
          </div>

          <div class="col-md-6 d-flex">
            <div class="card w-100 h-100">
              <div class="card-header">
                <h3 class="card-title">Ringkasan Sistem</h3>
              </div>
              <div class="card-body">
                <p>Jenis Barang: {{ \App\Kategori::count() }}</p>
                <p>User Aktif: {{ \App\User::count() }}</p>
                <p>Vendor Aktif: {{ \App\Vendor::count() }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    @endrole

  </div>
@endsection


<script>
  $(document).ready(function() {
  // Fungsi untuk menambahkan item baru
  function addItem(text, badgeClass, time) {
    const newItem = `
      <li>
        <span class="handle">
          <i class="fas fa-ellipsis-v"></i>
          <i class="fas fa-ellipsis-v"></i>
        </span>
        <div class="icheck-primary d-inline ml-2">
          <input type="checkbox" value="" name="todo" id="todoCheck${Date.now()}">
          <label for="todoCheck${Date.now()}"></label>
        </div>
        <span class="text">${text}</span>
        <small class="badge ${badgeClass}"><i class="far fa-clock"></i> ${time}</small>
        <div class="tools">
          <i class="fas fa-edit"></i>
          <i class="fas fa-trash"></i>
        </div>
      </li>
    `;
    $('.todo-list').append(newItem);
    saveToLocalStorage();
  }

  // Fungsi untuk menyimpan data ke local storage
  function saveToLocalStorage() {
    const items = [];
    $('.todo-list li').each(function() {
      const text = $(this).find('.text').text();
      const badgeClass = $(this).find('.badge').attr('class').split(' ').pop();
      const time = $(this).find('.badge').text();
      items.push({ text, badgeClass, time });
    });
    localStorage.setItem('todoList', JSON.stringify(items));
  }

  // Fungsi untuk memuat data dari local storage
  function loadFromLocalStorage() {
    const items = JSON.parse(localStorage.getItem('todoList')) || [];
    items.forEach(item => {
      addItem(item.text, item.badgeClass, item.time);
    });
  }

  // Load items from local storage on page load
  loadFromLocalStorage();

  // Event listener untuk tombol "Add item"
  $('.card-footer .btn-primary').click(function() {
    Swal.fire({
      title: 'Enter new to-do item:',
      input: 'text',
      showCancelButton: true,
      confirmButtonText: 'Add',
      showLoaderOnConfirm: true,
      preConfirm: (text) => {
        if (!text) {
          Swal.showValidationMessage('You need to write something!')
        }
        return text;
      }
    }).then((result) => {
      if (result.isConfirmed) {
        addItem(result.value, 'badge-secondary', 'Just now');
      }
    });
  });

  // Event listener untuk tombol edit
  $(document).on('click', '.todo-list .fa-edit', function() {
    const itemText = $(this).closest('li').find('.text').text();
    Swal.fire({
      title: 'Edit to-do item:',
      input: 'text',
      inputValue: itemText,
      showCancelButton: true,
      confirmButtonText: 'Save',
      showLoaderOnConfirm: true,
      preConfirm: (newText) => {
        if (!newText) {
          Swal.showValidationMessage('You need to write something!')
        }
        return newText;
      }
    }).then((result) => {
      if (result.isConfirmed) {
        $(this).closest('li').find('.text').text(result.value);
        saveToLocalStorage();
      }
    });
  });

  // Event listener untuk tombol delete
  $(document).on('click', '.todo-list .fa-trash', function() {
    const item = $(this).closest('li');
    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        item.remove();
        Swal.fire('Deleted!', 'Your item has been deleted.', 'success');
        saveToLocalStorage();
      }
    });
  });

  // Inisialisasi sortable
  $('.todo-list').sortable({
    placeholder: 'sort-highlight',
    handle: '.handle',
    forcePlaceholderSize: true,
    zIndex: 999999,
    stop: saveToLocalStorage // Save order when sorting stops
  });

  // Inisialisasi checkbox
  $('.todo-list').todoList({
    onCheck: function() {
      console.log('Item checked');
      saveToLocalStorage();
    },
    onUnCheck: function() {
      console.log('Item unchecked');
      saveToLocalStorage();
    }
  });
});
</script>