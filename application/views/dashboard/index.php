<div class="container-fluid">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/sb-admin-2.css'); ?>">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Utama</h1>
        <a href="<?= base_url('transaksi') ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-shopping-cart fa-sm text-white-50"></i> Buka Kasir (POS)
        </a>
    </div>

    <div class="card shadow mb-4 bg-gradient-primary text-white">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="font-weight-bold">Selamat datang, <?= $this->session->userdata('first_name') ?? 'Admin' ?>! 👋</h4>
                    <p class="mb-0">Berikut adalah ringkasan sistem toko Anda hari ini. Jangan lupa untuk mengecek ketersediaan stok barang.</p>
                </div>
                <div class="col-md-4 text-right d-none d-md-block">
                    <i class="fas fa-store fa-4x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Kategori</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= isset($total_kategori) ? $total_kategori : 0; ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tag fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Produk</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= isset($total_produk) ? $total_produk : 0; ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Stok Menipis</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= isset($ringkasan['stok_menipis']) ? $ringkasan['stok_menipis'] : (isset($total_menipis) ? $total_menipis : 0); ?> 
                            </div>
                            <small class="text-muted">Di bawah batas minimum</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Stok Habis</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= isset($ringkasan['stok_habis']) ? $ringkasan['stok_habis'] : (isset($total_habis) ? $total_habis : 0); ?> 
                            </div>
                            <small class="text-muted">Perlu restock segera</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-bolt"></i> Akses Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <a href="<?= base_url('transaksi') ?>" class="btn btn-outline-primary btn-block py-3 shadow-sm">
                                <i class="fas fa-desktop fa-2x mb-2 d-block"></i> Kasir
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="<?= base_url('stok') ?>" class="btn btn-outline-success btn-block py-3 shadow-sm">
                                <i class="fas fa-boxes fa-2x mb-2 d-block"></i> Stok
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="<?= base_url('produk') ?>" class="btn btn-outline-info btn-block py-3 shadow-sm">
                                <i class="fas fa-box-open fa-2x mb-2 d-block"></i> Produk
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="<?= base_url('laporan/laporan_laba') ?>" class="btn btn-outline-warning btn-block py-3 shadow-sm">
                                <i class="fas fa-chart-line fa-2x mb-2 d-block"></i> Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle"></i> Informasi toko</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mt-2 mb-4">
                        <img class="img-fluid px-3 px-sm-4 mt-3 mb-4 rounded shadow-sm" style="width: 13rem;" src="<?= base_url('assets/img/kaos.jpg') ?>" alt="Koleksi Baju">
                        <img class="img-fluid px-3 px-sm-4 mt-3 mb-4 rounded shadow-sm" style="width: 13rem;" src="<?= base_url('assets/img/adidas.jpg') ?>" alt="Koleksi Sepatu">
                    </div>
                    <p>Selamat datang di [Nama Toko], surganya outfit unik yang nggak akan lo temuin di pasaran! Kami mengkurasi pakaian-pakaian dengan sentuhan retro dan vintage buat lo yang berani tampil beda dan punya statement sendiri. Nggak cuma bikin lo tampil kece, setiap pieces di sini punya ceritanya masing-masing. Grab it fast, karena koleksi kita limited banget!</p>
                    <a href="<?= base_url('transaksi/riwayat') ?>">Lihat riwayat transaksi terakhir &rarr;</a>
                </div>
            </div>
        </div>

    </div>
</div>