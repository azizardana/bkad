<?php
/*
File: tambah_kategori_proses.php
Tujuan: Menerima data dari form tambah kategori dan menyimpan ke database
*/

// 1. Mulai Session dan Cek Keamanan
session_start();
if (
    !isset($_SESSION['sudah_login']) ||
    $_SESSION['sudah_login'] !== true ||
    $_SESSION['role'] !== 'admin'
) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Anda harus login sebagai admin terlebih dahulu.'];
    header("Location: ../login.php");
    exit;
}

// 2. Hubungkan ke Database
include '../koneksi.php';

// 3. Cek apakah request method POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Metode request tidak valid.'];
    header("Location: kelola_kategori.php");
    exit;
}

// 4. Ambil data dari form
$nama_kategori = isset($_POST['nama_kategori']) ? trim($_POST['nama_kategori']) : '';

// 5. Validasi Input
if (empty($nama_kategori)) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Nama kategori tidak boleh kosong.'];
    header("Location: kelola_kategori.php");
    exit;
}

// 6. Escape string untuk keamanan
$nama_kategori = mysqli_real_escape_string($koneksi, $nama_kategori);

// 7. Cek apakah nama kategori sudah ada
$query_cek = "SELECT * FROM kategori WHERE nama_kategori = '$nama_kategori'";
$hasil_cek = mysqli_query($koneksi, $query_cek);

if (mysqli_num_rows($hasil_cek) > 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Nama kategori sudah ada. Gunakan nama lain.'];
    header("Location: kelola_kategori.php");
    exit;
}

// 8. Query INSERT
$query_insert = "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')";

// 9. Eksekusi Query
if (mysqli_query($koneksi, $query_insert)) {
    // Berhasil tambah kategori
    $_SESSION['pesan'] = [
        'jenis' => 'sukses', 
        'isi' => "Kategori '$nama_kategori' berhasil ditambahkan!"
    ];
} else {
    // Gagal tambah kategori
    $_SESSION['pesan'] = [
        'jenis' => 'gagal', 
        'isi' => 'Gagal menambahkan kategori: ' . mysqli_error($koneksi)
    ];
}

// 10. Redirect kembali ke kelola kategori
header("Location: kelola_kategori.php");

// 11. Tutup koneksi
mysqli_close($koneksi);
exit;
?>