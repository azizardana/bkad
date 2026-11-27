<?php
/*
File: hapus_user.php
Tujuan: Menghapus data user dari database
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

// 3. Cek apakah ada ID di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID user tidak valid.'];
    header("Location: kelola_user.php");
    exit;
}

// 4. Ambil dan validasi ID
$id_user = (int)$_GET['id'];

if ($id_user <= 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID user tidak valid.'];
    header("Location: kelola_user.php");
    exit;
}

// 5. Cek apakah user yang akan dihapus adalah diri sendiri
if ($id_user == $_SESSION['id_user']) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Anda tidak dapat menghapus akun Anda sendiri.'];
    header("Location: kelola_user.php");
    exit;
}

// 6. Cek apakah user exist di database
$query_cek = "SELECT nama_lengkap, role FROM users WHERE id_user = $id_user";
$hasil_cek = mysqli_query($koneksi, $query_cek);

if (mysqli_num_rows($hasil_cek) == 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'User tidak ditemukan.'];
    header("Location: kelola_user.php");
    exit;
}

$data_user = mysqli_fetch_assoc($hasil_cek);
$nama_lengkap = $data_user['nama_lengkap'];
$role = $data_user['role'];

// 7. Query DELETE
$query_delete = "DELETE FROM users WHERE id_user = $id_user";

// 8. Eksekusi Query
if (mysqli_query($koneksi, $query_delete)) {
    // Berhasil hapus
    $role_label = ($role == 'admin') ? 'Admin' : 'Kasubbag';
    
    $_SESSION['pesan'] = [
        'jenis' => 'sukses', 
        'isi' => "User '$nama_lengkap' ($role_label) berhasil dihapus!"
    ];
} else {
    // Gagal hapus
    $_SESSION['pesan'] = [
        'jenis' => 'gagal', 
        'isi' => 'Gagal menghapus user: ' . mysqli_error($koneksi)
    ];
}

// 9. Redirect kembali ke kelola user
header("Location: kelola_user.php");

// 10. Tutup koneksi
mysqli_close($koneksi);
exit;
?>