<?php
/*
File: tambah_user_proses.php
Tujuan: Menerima data dari 'tambah_user.php' dan menyimpan ke database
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
    header("Location: kelola_user.php");
    exit;
}

// 4. Ambil data dari form
$nama_lengkap = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$role = isset($_POST['role']) ? trim($_POST['role']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$password_konfirmasi = isset($_POST['password_konfirmasi']) ? trim($_POST['password_konfirmasi']) : '';

// 5. Validasi Input
if (empty($nama_lengkap)) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Nama lengkap tidak boleh kosong.'];
    header("Location: tambah_user.php");
    exit;
}

if (empty($email)) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Email tidak boleh kosong.'];
    header("Location: tambah_user.php");
    exit;
}

// Validasi format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Format email tidak valid.'];
    header("Location: tambah_user.php");
    exit;
}

if (empty($role)) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Role harus dipilih.'];
    header("Location: tambah_user.php");
    exit;
}

// Validasi role yang diperbolehkan
if ($role !== 'admin' && $role !== 'kasubbag') {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Role tidak valid.'];
    header("Location: tambah_user.php");
    exit;
}

if (empty($password)) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Password tidak boleh kosong.'];
    header("Location: tambah_user.php");
    exit;
}

// Validasi panjang password
if (strlen($password) < 6) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Password minimal 6 karakter.'];
    header("Location: tambah_user.php");
    exit;
}

// Validasi password match
if ($password !== $password_konfirmasi) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Password dan Konfirmasi Password tidak cocok.'];
    header("Location: tambah_user.php");
    exit;
}

// 6. Escape string untuk keamanan
$nama_lengkap = mysqli_real_escape_string($koneksi, $nama_lengkap);
$email = mysqli_real_escape_string($koneksi, $email);
$role = mysqli_real_escape_string($koneksi, $role);

// 7. Cek apakah email sudah terdaftar
$query_cek = "SELECT * FROM users WHERE email = '$email'";
$hasil_cek = mysqli_query($koneksi, $query_cek);

if (mysqli_num_rows($hasil_cek) > 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Email sudah terdaftar. Gunakan email lain.'];
    header("Location: tambah_user.php");
    exit;
}

// 8. Hash password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// 9. Query INSERT
$query_insert = "INSERT INTO users (nama_lengkap, email, password, role) 
                 VALUES ('$nama_lengkap', '$email', '$password_hash', '$role')";

// 10. Eksekusi Query
if (mysqli_query($koneksi, $query_insert)) {
    // Berhasil tambah user
    $role_label = ($role == 'admin') ? 'Admin (Operator)' : 'Kasubbag';
    
    $_SESSION['pesan'] = [
        'jenis' => 'sukses', 
        'isi' => "User baru berhasil ditambahkan dengan role $role_label!"
    ];
    header("Location: kelola_user.php");
    exit;
    
} else {
    // Gagal tambah user
    $_SESSION['pesan'] = [
        'jenis' => 'gagal', 
        'isi' => 'Gagal menambahkan user: ' . mysqli_error($koneksi)
    ];
    header("Location: tambah_user.php");
    exit;
}

// 11. Tutup koneksi
mysqli_close($koneksi);
?>