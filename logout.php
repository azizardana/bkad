<?php
/*
File: logout.php
Tujuan: Menghancurkan session dan mengembalikan user ke halaman login.
*/

// 1. Mulai session
session_start();

// 2. Hapus semua variabel session
$pesan = [
    'jenis' => 'sukses',
    'isi' => 'Anda telah berhasil logout.'
];

// 3. Hancurkan session
session_destroy();

// 4. Alihkan (redirect) ke halaman login dengan pesan via SESSION
$_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Anda telah berhasil logout.'];
header("Location: login.php");
exit;

// 5. Mulai session BARU (hanya untuk membawa pesan)
session_start();
$_SESSION['pesan'] = $pesan;

// 6. Alihkan (redirect) ke halaman login
header("Location: login.php");
exit;

?>