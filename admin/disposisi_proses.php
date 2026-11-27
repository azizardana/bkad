<?php
/*
File: disposisi_proses.php
Tujuan: Menyimpan data disposisi baru ke DB dan meng-update status surat.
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

    // 4. Ambil data dari form dan amankan
    $id_surat_masuk = (int)$_POST['id_surat_masuk'];
    $id_user_pemberi = (int)$_POST['id_user_pemberi'];
    $id_user_penerima = (int)$_POST['id_user_penerima'];
    $instruksi = mysqli_real_escape_string($koneksi, $_POST['instruksi']);

    // 5. Validasi sederhana
    if (empty($id_surat_masuk) || empty($id_user_pemberi) || empty($id_user_penerima) || empty($instruksi)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Semua form wajib diisi.'];
        // Kembalikan ke halaman disposisi surat yang spesifik
        header("Location: disposisi_surat.php?id=" . $id_surat_masuk);
        exit;
    }

    // 6. Buat Query SQL untuk INSERT ke tabel 'disposisi'
    // Status baca default-nya 'Belum'
    $query_insert = "INSERT INTO disposisi 
                        (id_surat_masuk, id_user_pemberi, id_user_penerima, instruksi, status_baca)
                     VALUES 
                        ($id_surat_masuk, $id_user_pemberi, $id_user_penerima, '$instruksi', 'Belum')";

    // 7. Eksekusi Query Insert
    if (mysqli_query($koneksi, $query_insert)) {
        
        // --- BERHASIL INSERT DISPOSISI ---
        
        // 8. LANGKAH PENTING: Update status di tabel 'surat_masuk'
        $query_update = "UPDATE surat_masuk 
                         SET status_disposisi = 'Sudah' 
                         WHERE id_surat = $id_surat_masuk";
                         
        mysqli_query($koneksi, $query_update); // Eksekusi query update

        // 9. Set pesan sukses dan kembalikan
        $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Disposisi baru berhasil ditambahkan.'];
        header("Location: disposisi_surat.php?id=" . $id_surat_masuk);
        exit;

    } else {
        // --- GAGAL INSERT ---
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal menyimpan data disposisi: ' . mysqli_error($koneksi)];
        header("Location: disposisi_surat.php?id=" . $id_surat_masuk);
        exit;
    }

} else {
    // Jika file diakses langsung, tendang
    header("Location: kelola_surat_masuk.php");
    exit;
}
?>