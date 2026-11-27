<?php
/*
File: hapus_surat_keluar.php
VERSI 3.0 - Improved Security
*/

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

include '../koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID tidak valid.'];
    header("Location: kelola_surat_keluar.php");
    exit;
}

$id_surat_keluar = (int)$_GET['id'];

// Ambil nama file
$query = "SELECT file_arsip FROM surat_keluar WHERE id_surat_keluar = $id_surat_keluar";
$hasil = mysqli_query($koneksi, $query);

if (mysqli_num_rows($hasil) == 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Data tidak ditemukan.'];
    header("Location: kelola_surat_keluar.php");
    exit;
}

$data = mysqli_fetch_assoc($hasil);
$nama_file = $data['file_arsip'];

// Hapus dari database
$query_delete = "DELETE FROM surat_keluar WHERE id_surat_keluar = $id_surat_keluar";

if (mysqli_query($koneksi, $query_delete)) {
    
    // Hapus file fisik
    if (!empty($nama_file)) {
        $path_file = '../uploads/surat_keluar/' . $nama_file;
        if (file_exists($path_file)) {
            unlink($path_file);
        }
    }

    $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Surat keluar berhasil dihapus! ✓'];
} else {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal menghapus: ' . mysqli_error($koneksi)];
}

header("Location: kelola_surat_keluar.php");
exit;
?>