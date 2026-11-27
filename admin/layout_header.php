<?php
// 1. Mulai Session dan Cek Keamanan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['sudah_login']) ||
    $_SESSION['sudah_login'] !== true ||
    $_SESSION['role'] !== 'admin'
) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Anda harus login terlebih dahulu.'];
    header("Location: ../login.php");
    exit;
}

// 2. Ambil nama admin
$nama_admin = $_SESSION['nama_lengkap'];

// 3. Hubungkan ke Database
include '../koneksi.php';

// 4. Fungsi untuk highlight menu aktif
function isActive($page) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page == $page) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin E-Arsip - BKAD</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">
    
 <style>
/* Custom Styles */
.brand-link {
    /* Mengembalikan style brand-link ke standar AdminLTE */
    border-bottom: 1px solid #4b545c;
    /* Hapus height: 220px !important; dan display: block !important; */
}


.brand-image { 
    width: **90px** !important; /* Diatur ke 90px */
    height: **90px** !important; /* Diatur ke 90px */
    object-fit: contain; 
    margin-right: 10px; /* Tambah jarak dengan teks */
    margin-left: 10px; /* Tambah jarak dari sisi sidebar */
    
}

.user-panel .info a {
    color: #c2c7d0;
}
.user-panel .info a:hover {
    color: #fff;
}
.user-panel .info small {
    display: block;
    font-size: 0.75rem;
    color: #6c757d;
}
/* Alert Styling */
.alert-dismissible .close {
    padding: 0.5rem 1.25rem;
}

</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="dashboard_admin.php" class="nav-link">
                    <i class="fas fa-home"></i> Home
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
                    <i class="far fa-user"></i>
                    <span class="d-none d-md-inline ml-1"><?php echo htmlspecialchars($nama_admin); ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-user mr-2"></i> Profil
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="../logout.php" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin logout?');">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </div>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>
        </ul>
    </nav>
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="dashboard_admin.php" class="brand-link **d-flex align-items-center**"> 
        <img src="../assets/img/Logo_kabupaten_asahan.gif" 
             alt="Logo Asahan" 
             class="brand-image"
             style="opacity: .8"> 
        <span class="brand-text font-weight-light">BKAD E-ARSIP</span>
    </a>


        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($nama_admin); ?>&background=28a745&color=fff&size=128" 
                            class="img-circle elevation-2" 
                            alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block"><?php echo htmlspecialchars($nama_admin); ?></a>
                    <small class="text-muted">Administrator</small>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    
                    <li class="nav-item">
                        <a href="dashboard_admin.php" class="nav-link <?php echo isActive('dashboard_admin.php'); ?>">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">MANAJEMEN ARSIP</li>

                    <li class="nav-item">
                        <a href="kelola_surat_masuk.php" class="nav-link <?php echo isActive('kelola_surat_masuk.php'); ?>">
                            <i class="nav-icon fas fa-inbox"></i>
                            <p>Surat Masuk</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="kelola_surat_keluar.php" class="nav-link <?php echo isActive('kelola_surat_keluar.php'); ?>">
                            <i class="nav-icon fas fa-paper-plane"></i>
                            <p>Surat Keluar</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="laporan.php" class="nav-link <?php echo isActive('laporan.php'); ?>">
                            <i class="nav-icon fas fa-file-pdf"></i>
                            <p>Cetak Laporan</p>
                        </a>
                    </li>

                    <li class="nav-header">PENGATURAN</li>

                    <li class="nav-item">
                        <a href="kelola_kategori.php" class="nav-link <?php echo isActive('kelola_kategori.php'); ?>">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Kelola Kategori</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="kelola_user.php" class="nav-link <?php echo isActive('kelola_user.php'); ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Kelola User</p>
                        </a>
                    </li>

                </ul>
            </nav>
            </div>
        </aside>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0" id="page-title">Dashboard</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard_admin.php">Home</a></li>
                            <li class="breadcrumb-item active" id="breadcrumb-current">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <section class="content">
            <div class="container-fluid">
            