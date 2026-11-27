<?php
// 1. Mulai Session
session_start();

// 2. Cek apakah user sudah login
if (!isset($_SESSION['sudah_login']) || $_SESSION['sudah_login'] !== true) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Anda harus login terlebih dahulu.'];
    header("Location: ../login.php");
    exit;
}

// 3. Cek role user (hanya admin yang boleh edit kategori)
if ($_SESSION['role'] !== 'admin') {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Anda tidak memiliki akses untuk mengedit kategori.'];
    header("Location: kelola_kategori.php");
    exit;
}

// 4. Include koneksi database
include '../koneksi.php';

// 5. Cek apakah request method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Metode request tidak valid.'];
    header("Location: kelola_kategori.php");
    exit;
}

// 6. Ambil dan validasi data dari form
$id_kategori = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 0;
$nama_kategori = isset($_POST['nama_kategori']) ? trim($_POST['nama_kategori']) : '';

// 7. Validasi input
if (empty($id_kategori) || $id_kategori <= 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID kategori tidak valid.'];
    header("Location: kelola_kategori.php");
    exit;
}

if (empty($nama_kategori)) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Nama kategori tidak boleh kosong.'];
    header("Location: kelola_kategori.php?edit=" . $id_kategori);
    exit;
}

// 8. Escape string untuk keamanan
$nama_kategori = mysqli_real_escape_string($koneksi, $nama_kategori);

// 9. Cek apakah kategori dengan ID tersebut ada
$query_cek = "SELECT * FROM kategori WHERE id_kategori = $id_kategori";
$hasil_cek = mysqli_query($koneksi, $query_cek);

if (mysqli_num_rows($hasil_cek) == 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Kategori tidak ditemukan.'];
    header("Location: kelola_kategori.php");
    exit;
}

// 10. Cek apakah nama kategori sudah digunakan oleh kategori lain
$query_duplikat = "SELECT * FROM kategori 
                   WHERE nama_kategori = '$nama_kategori' 
                   AND id_kategori != $id_kategori";
$hasil_duplikat = mysqli_query($koneksi, $query_duplikat);

if (mysqli_num_rows($hasil_duplikat) > 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Nama kategori sudah digunakan. Silakan gunakan nama lain.'];
    header("Location: kelola_kategori.php?edit=" . $id_kategori);
    exit;
}

// 11. Query UPDATE
$query_update = "UPDATE kategori 
                 SET nama_kategori = '$nama_kategori' 
                 WHERE id_kategori = $id_kategori";

// 12. Eksekusi query
if (mysqli_query($koneksi, $query_update)) {
    $_SESSION['pesan'] = [
        'jenis' => 'sukses', 
        'isi' => 'Kategori berhasil diupdate!'
    ];
    header("Location: kelola_kategori.php");
} else {
    $_SESSION['pesan'] = [
        'jenis' => 'gagal', 
        'isi' => 'Gagal mengupdate kategori: ' . mysqli_error($koneksi)
    ];
    header("Location: kelola_kategori.php?edit=" . $id_kategori);
}

// 13. Tutup koneksi
mysqli_close($koneksi);
exit;
?>