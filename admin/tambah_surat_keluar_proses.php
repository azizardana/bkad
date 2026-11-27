<?php
/*
File: tambah_surat_keluar_proses.php
VERSI 3.0 - Improved Security
*/

// 1. Mulai Session dan Cek Keamanan
session_start();
if (
    !isset($_SESSION['sudah_login']) ||
    $_SESSION['sudah_login'] !== true ||
    $_SESSION['role'] !== 'admin'
) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Anda harus login terlebih dahulu.'];
    header("Location: ../login.php");
    exit;
}

// 2. Hubungkan ke Database
include '../koneksi.php';

// 3. Cek apakah data dikirim via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 4. Ambil Data dari Form
    $nomor_surat = mysqli_real_escape_string($koneksi, trim($_POST['nomor_surat']));
    $tujuan_surat = mysqli_real_escape_string($koneksi, trim($_POST['tujuan_surat']));
    $perihal = mysqli_real_escape_string($koneksi, trim($_POST['perihal']));
    $tanggal_surat = $_POST['tanggal_surat'];
    $id_admin_penginput = (int)$_POST['id_admin_penginput'];

    // Validasi Input
    if (empty($nomor_surat) || empty($tujuan_surat) || empty($perihal) || empty($tanggal_surat)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Semua field wajib harus diisi.'];
        header("Location: tambah_surat_keluar.php");
        exit;
    }

    // Validasi Format Tanggal
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_surat)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Format tanggal tidak valid.'];
        header("Location: tambah_surat_keluar.php");
        exit;
    }

    // Cek Duplikasi Nomor Surat
    $cek_duplikat = mysqli_query($koneksi, "SELECT id_surat_keluar FROM surat_keluar WHERE nomor_surat = '$nomor_surat'");
    if (mysqli_num_rows($cek_duplikat) > 0) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Nomor surat sudah ada dalam database.'];
        header("Location: tambah_surat_keluar.php");
        exit;
    }

    // Ambil Kategori (Opsional)
    if (!empty($_POST['id_kategori'])) {
        $id_kategori = (int)$_POST['id_kategori'];
    } else {
        $id_kategori = "NULL";
    }

    // 5. Validasi File Upload
    if (!isset($_FILES['file_arsip']) || $_FILES['file_arsip']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! File arsip harus di-upload.'];
        header("Location: tambah_surat_keluar.php");
        exit;
    }

    $file_arsip_info = $_FILES['file_arsip'];
    $file_nama = $file_arsip_info['name'];
    $file_tmp_name = $file_arsip_info['tmp_name'];
    $file_size = $file_arsip_info['size'];

    // Validasi Ukuran
    if ($file_size > 2097152) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Ukuran file maksimal 2MB.'];
        header("Location: tambah_surat_keluar.php");
        exit;
    }

    // Validasi Ekstensi
    $file_ext = strtolower(pathinfo($file_nama, PATHINFO_EXTENSION));
    $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

    if (!in_array($file_ext, $allowed_ext)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Tipe file tidak diizinkan.'];
        header("Location: tambah_surat_keluar.php");
        exit;
    }

    // Validasi MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file_tmp_name);
    finfo_close($finfo);
    
    $allowed_mime = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
    if (!in_array($mime_type, $allowed_mime)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Tipe MIME file tidak valid.'];
        header("Location: tambah_surat_keluar.php");
        exit;
    }

    // Buat Nama File Unik
    $nama_file_baru = uniqid('SK_', true) . '_' . time() . '.' . $file_ext;
    $folder_tujuan = '../uploads/surat_keluar/';
    
    if (!is_dir($folder_tujuan)) {
        mkdir($folder_tujuan, 0755, true);
    }
    
    $file_tujuan = $folder_tujuan . $nama_file_baru;

    // Upload File
    if (move_uploaded_file($file_tmp_name, $file_tujuan)) {
        
        // Simpan ke Database
        if ($id_kategori === "NULL") {
            $query = "INSERT INTO surat_keluar 
                        (nomor_surat, tanggal_surat, tujuan_surat, perihal, file_arsip, id_admin_pembuat)
                      VALUES 
                        ('$nomor_surat', '$tanggal_surat', '$tujuan_surat', '$perihal', '$nama_file_baru', $id_admin_penginput)";
        } else {
            $query = "INSERT INTO surat_keluar 
                        (nomor_surat, tanggal_surat, tujuan_surat, perihal, id_kategori, file_arsip, id_admin_pembuat)
                      VALUES 
                        ('$nomor_surat', '$tanggal_surat', '$tujuan_surat', '$perihal', $id_kategori, '$nama_file_baru', $id_admin_penginput)";
        }

        if (mysqli_query($koneksi, $query)) {
            $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Surat keluar berhasil ditambahkan! ✓'];
            header("Location: kelola_surat_keluar.php");
            exit;
        } else {
            unlink($file_tujuan);
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal menyimpan ke database: ' . mysqli_error($koneksi)];
            header("Location: tambah_surat_keluar.php");
            exit;
        }

    } else {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal memindahkan file.'];
        header("Location: tambah_surat_keluar.php");
        exit;
    }

} else {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Akses tidak valid.'];
    header("Location: kelola_surat_keluar.php");
    exit;
}
?>