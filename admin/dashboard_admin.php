<?php
// 1. Panggil Header Template
include 'layout_header.php';

// 2. AMBIL DATA STATISTIK
$query_users = "SELECT COUNT(id_user) AS total_users FROM users";
$hasil_users = mysqli_query($koneksi, $query_users);
$total_users = mysqli_fetch_assoc($hasil_users)['total_users'];

$query_surat_masuk = "SELECT COUNT(id_surat) AS total_surat_masuk FROM surat_masuk";
$hasil_surat_masuk = mysqli_query($koneksi, $query_surat_masuk);
$total_surat_masuk = mysqli_fetch_assoc($hasil_surat_masuk)['total_surat_masuk'];

$query_surat_keluar = "SELECT COUNT(id_surat_keluar) AS total_surat_keluar FROM surat_keluar";
$hasil_surat_keluar = mysqli_query($koneksi, $query_surat_keluar);
$total_surat_keluar = mysqli_fetch_assoc($hasil_surat_keluar)['total_surat_keluar'];

$total_arsip = $total_surat_masuk + $total_surat_keluar;
?>

<!-- Set judul halaman -->
<script>
    document.getElementById('page-title').innerHTML = 'Dashboard';
    document.getElementById('breadcrumb-current').innerHTML = 'Dashboard';
</script>

<?php
// Tampilkan Flash Message
if (isset($_SESSION['pesan'])) {
    $class_bootstrap = ($_SESSION['pesan']['jenis'] == 'sukses') ? 'alert alert-success' : 'alert alert-danger';
    echo '<div class="' . $class_bootstrap . ' alert-dismissible fade show" role="alert">';
    echo '<i class="icon fas fa-' . ($_SESSION['pesan']['jenis'] == 'sukses' ? 'check' : 'ban') . '"></i> ';
    echo htmlspecialchars($_SESSION['pesan']['isi']);
    echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
    echo '<span aria-hidden="true">&times;</span></button></div>';
    unset($_SESSION['pesan']);
}
?>

<!-- Small boxes (Stat box) -->
<div class="row">
    <!-- Total Surat Masuk -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?php echo $total_surat_masuk; ?></h3>
                <p>Total Surat Masuk</p>
            </div>
            <div class="icon">
                <i class="fas fa-inbox"></i>
            </div>
            <a href="kelola_surat_masuk.php" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Surat Keluar -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?php echo $total_surat_keluar; ?></h3>
                <p>Total Surat Keluar</p>
            </div>
            <div class="icon">
                <i class="fas fa-paper-plane"></i>
            </div>
            <a href="kelola_surat_keluar.php" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Arsip -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?php echo $total_arsip; ?></h3>
                <p>Total Arsip</p>
            </div>
            <div class="icon">
                <i class="fas fa-archive"></i>
            </div>
            <a href="#" class="small-box-footer">
                <span style="opacity: 0;">.</span>
            </a>
        </div>
    </div>

    <!-- Total Pengguna -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?php echo $total_users; ?></h3>
                <p>Total Pengguna</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="kelola_user.php" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>
<!-- /.row -->

<!-- Main row -->
<div class="row">
    <!-- Welcome Card -->
    <div class="col-md-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-shield"></i> Selamat Datang
                </h3>
            </div>
            <div class="card-body">
                <h4>Halo, <strong><?php echo htmlspecialchars($nama_admin); ?></strong>!</h4>
                <p class="lead">Anda telah berhasil login sebagai Administrator.</p>
                <hr>
                <p>Gunakan menu navigasi di samping untuk mengelola:</p>
                <ul>
                    <li><strong>Surat Masuk</strong> - Kelola arsip surat yang masuk</li>
                    <li><strong>Surat Keluar</strong> - Kelola arsip surat yang keluar</li>
                    <li><strong>Laporan</strong> - Cetak laporan arsip</li>
                    <li><strong>Kategori & User</strong> - Pengaturan sistem</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-4">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-bolt"></i> Quick Actions
                </h3>
            </div>
            <div class="card-body">
                <a href="kelola_surat_masuk.php" class="btn btn-info btn-block">
                    <i class="fas fa-plus"></i> Tambah Surat Masuk
                </a>
                <a href="kelola_surat_keluar.php" class="btn btn-success btn-block">
                    <i class="fas fa-plus"></i> Tambah Surat Keluar
                </a>
                <a href="laporan.php" class="btn btn-warning btn-block">
                    <i class="fas fa-print"></i> Cetak Laporan
                </a>
                <a href="kelola_user.php" class="btn btn-danger btn-block">
                    <i class="fas fa-user-plus"></i> Tambah User
                </a>
            </div>
        </div>

        <!-- Info Box -->
        <div class="info-box bg-gradient-info">
            <span class="info-box-icon"><i class="far fa-calendar-alt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Tanggal Hari Ini</span>
                <span class="info-box-number"><?php echo date('d F Y'); ?></span>
                <div class="progress">
                    <div class="progress-bar" style="width: 100%"></div>
                </div>
                <span class="progress-description">
                    <?php echo date('l'); ?>
                </span>
            </div>
        </div>
    </div>
</div>
<!-- /.row -->

<?php
// Panggil Footer Template
include 'layout_footer.php';
?>