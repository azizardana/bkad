<?php
/*
File: hapus_surat_masuk.php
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

// 3. Cek apakah ada ID di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID surat tidak valid.'];
    header("Location: kelola_surat_masuk.php");
    exit;
}

// 4. Ambil ID surat
$id_surat = (int)$_GET['id'];

// 5. Ambil data surat untuk mendapatkan nama file
$query = "SELECT file_arsip FROM surat_masuk WHERE id_surat = $id_surat";
$hasil = mysqli_query($koneksi, $query);

if (mysqli_num_rows($hasil) == 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Data surat tidak ditemukan.'];
    header("Location: kelola_surat_masuk.php");
    exit;
}

$data = mysqli_fetch_assoc($hasil);
$nama_file = $data['file_arsip'];

// 6. Hapus data dari database
$query_delete = "DELETE FROM surat_masuk WHERE id_surat = $id_surat";

if (mysqli_query($koneksi, $query_delete)) {
    
    // 7. Jika berhasil hapus dari DB, hapus juga file fisiknya
    if (!empty($nama_file)) {
        $path_file = '../uploads/surat_masuk/' . $nama_file;
        if (file_exists($path_file)) {
            if (unlink($path_file)) {
                $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Surat dan file arsip berhasil dihapus! ✓'];
            } else {
                $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Surat berhasil dihapus, tapi file fisik gagal dihapus.'];
            }
        } else {
            $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Surat berhasil dihapus (file sudah tidak ada).'];
        }
    } else {
        $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Surat berhasil dihapus! ✓'];
    }

} else {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal menghapus surat: ' . mysqli_error($koneksi)];
}

// 8. Redirect kembali
header("Location: kelola_surat_masuk.php");
exit;
?>