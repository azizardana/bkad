<?php
/*
File: hapus_kategori.php
Tujuan: Menghapus data kategori berdasarkan ID.
*/



// 2. Hubungkan ke Database
include '../koneksi.php';

// 3. Cek apakah ID ada di URL
if (isset($_GET['id'])) {
    
    $id_kategori_hapus = (int)$_GET['id'];

    // 4. Buat Query SQL untuk DELETE
    $query = "DELETE FROM kategori WHERE id_kategori = $id_kategori_hapus";

    // 5. Eksekusi Query
    if (mysqli_query($koneksi, $query)) {
        
        // Cek apakah ada baris yang terhapus
        if (mysqli_affected_rows($koneksi) > 0) {
            // --- BERHASIL DIHAPUS ---
            $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Kategori berhasil dihapus.'];
        } else {
            // ID tidak ditemukan
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID kategori tidak ditemukan.'];
        }
        
    } else {
        // --- GAGAL DIHAPUS ---
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal menghapus data: ' . mysqli_error($koneksi)];
    }

    // 6. Kembalikan ke halaman kelola_kategori.php
    header("Location: kelola_kategori.php");
    exit;

} else {
    // Jika file diakses langsung tanpa ID
    header("Location: kelola_kategori.php");
    exit;
}
?>