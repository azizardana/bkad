<?php
/*
File: edit_user_proses.php
Tujuan: Menerima data dari 'edit_user.php' dan meng-UPDATE data di database.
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

// 4. Ambil data dari form dan amankan
$id_user = isset($_POST['id_user']) ? (int)$_POST['id_user'] : 0;
$nama_lengkap = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
$role = isset($_POST['role']) ? trim($_POST['role']) : '';
$password_baru = isset($_POST['password']) ? trim($_POST['password']) : '';

// 5. Validasi Input
if (empty($id_user) || $id_user <= 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID user tidak valid.'];
    header("Location: kelola_user.php");
    exit;
}

if (empty($nama_lengkap)) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Nama lengkap tidak boleh kosong.'];
    header("Location: edit_user.php?id=" . $id_user);
    exit;
}

if (empty($role)) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Role harus dipilih.'];
    header("Location: edit_user.php?id=" . $id_user);
    exit;
}

// Validasi role yang diperbolehkan
$allowed_roles = ['admin', 'staff', 'user'];
if (!in_array($role, $allowed_roles)) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Role tidak valid.'];
    header("Location: edit_user.php?id=" . $id_user);
    exit;
}

// Validasi password jika diisi
if (!empty($password_baru) && strlen($password_baru) < 6) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Password minimal 6 karakter.'];
    header("Location: edit_user.php?id=" . $id_user);
    exit;
}

// 6. Escape string untuk keamanan
$nama_lengkap = mysqli_real_escape_string($koneksi, $nama_lengkap);
$role = mysqli_real_escape_string($koneksi, $role);

// 7. Cek apakah user dengan ID tersebut ada
$query_cek = "SELECT * FROM users WHERE id_user = $id_user";
$hasil_cek = mysqli_query($koneksi, $query_cek);

if (mysqli_num_rows($hasil_cek) == 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'User tidak ditemukan.'];
    header("Location: kelola_user.php");
    exit;
}

// 8. Buat Query UPDATE
// Query dasar tanpa password
$query = "UPDATE users SET 
            nama_lengkap = '$nama_lengkap', 
            role = '$role' 
          WHERE id_user = $id_user";

// 9. Jika password diisi, update juga passwordnya
if (!empty($password_baru)) {
    // Hash password dengan password_hash
    $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
    
    // Update query untuk include password
    $query = "UPDATE users SET 
                nama_lengkap = '$nama_lengkap', 
                role = '$role',
                password = '$password_hash' 
              WHERE id_user = $id_user";
}

// 10. Eksekusi Query
if (mysqli_query($koneksi, $query)) {
    // Berhasil update
    $pesan_sukses = 'Data user berhasil diupdate';
    if (!empty($password_baru)) {
        $pesan_sukses .= ' (termasuk password)';
    }
    
    $_SESSION['pesan'] = [
        'jenis' => 'sukses', 
        'isi' => $pesan_sukses . '!'
    ];
    header("Location: kelola_user.php");
    exit;
    
} else {
    // Gagal update
    $_SESSION['pesan'] = [
        'jenis' => 'gagal', 
        'isi' => 'Gagal mengupdate data: ' . mysqli_error($koneksi)
    ];
    header("Location: edit_user.php?id=" . $id_user);
    exit;
}

// 11. Tutup koneksi
mysqli_close($koneksi);
?>