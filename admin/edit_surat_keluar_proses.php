<?php
/*
File: edit_surat_keluar_proses.php
VERSI 3.0 - Improved Security - FIXED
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

// 3. Cek POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_surat_keluar = (int)$_POST['id_surat_keluar'];
    $nomor_surat = mysqli_real_escape_string($koneksi, trim($_POST['nomor_surat']));
    $tujuan_surat = mysqli_real_escape_string($koneksi, trim($_POST['tujuan_surat'])); // PERBAIKAN: tujuan_surat
    $perihal = mysqli_real_escape_string($koneksi, trim($_POST['perihal']));
    $tanggal_surat = $_POST['tanggal_surat'];
    $file_arsip_lama = $_POST['file_arsip_lama'];

    // Validasi Input
    if (empty($nomor_surat) || empty($tujuan_surat) || empty($perihal)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Field wajib harus diisi.'];
        header("Location: edit_surat_keluar.php?id=$id_surat_keluar");
        exit;
    }

    // Validasi Format Tanggal
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_surat)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Format tanggal tidak valid.'];
        header("Location: edit_surat_keluar.php?id=$id_surat_keluar");
        exit;
    }

    // Cek Duplikat
    $cek_duplikat = mysqli_query($koneksi, 
        "SELECT id_surat_keluar FROM surat_keluar WHERE nomor_surat = '$nomor_surat' AND id_surat_keluar != $id_surat_keluar"
    );
    if (mysqli_num_rows($cek_duplikat) > 0) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Nomor surat sudah digunakan.'];
        header("Location: edit_surat_keluar.php?id=$id_surat_keluar");
        exit;
    }

    // Kategori
    if (!empty($_POST['id_kategori'])) {
        $id_kategori = (int)$_POST['id_kategori'];
        $set_kategori = "id_kategori = $id_kategori";
    } else {
        $set_kategori = "id_kategori = NULL";
    }

    // Proses File Baru
    $nama_file_final = $file_arsip_lama;
    $hapus_file_lama = false;

    if (isset($_FILES['file_arsip']) && $_FILES['file_arsip']['error'] === UPLOAD_ERR_OK) {
        
        $file_size = $_FILES['file_arsip']['size'];
        $file_tmp = $_FILES['file_arsip']['tmp_name'];
        $file_name = $_FILES['file_arsip']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Validasi Ukuran
        if ($file_size > 2097152) {
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'File terlalu besar (max 2MB).'];
            header("Location: edit_surat_keluar.php?id=$id_surat_keluar");
            exit;
        }

        // Validasi Ekstensi
        $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];
        if (!in_array($file_ext, $allowed_ext)) {
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Tipe file tidak valid.'];
            header("Location: edit_surat_keluar.php?id=$id_surat_keluar");
            exit;
        }

        // Validasi MIME
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file_tmp);
        finfo_close($finfo);
        
        $allowed_mime = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($mime_type, $allowed_mime)) {
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Tipe MIME file tidak valid.'];
            header("Location: edit_surat_keluar.php?id=$id_surat_keluar");
            exit;
        }

        $nama_file_baru = uniqid('SK_', true) . '_' . time() . '.' . $file_ext;
        $folder = '../uploads/surat_keluar/';
        
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        if (move_uploaded_file($file_tmp, $folder . $nama_file_baru)) {
            $nama_file_final = $nama_file_baru;
            $hapus_file_lama = true;
        } else {
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal mengupload file baru.'];
            header("Location: edit_surat_keluar.php?id=$id_surat_keluar");
            exit;
        }
    }

    // Update Database - PERBAIKAN: tanpa tanggal_kirim, pakai tujuan_surat
    $query = "UPDATE surat_keluar SET 
                nomor_surat = '$nomor_surat',
                tujuan_surat = '$tujuan_surat',
                perihal = '$perihal',
                tanggal_surat = '$tanggal_surat',
                $set_kategori,
                file_arsip = '$nama_file_final'
              WHERE id_surat_keluar = $id_surat_keluar";

    if (mysqli_query($koneksi, $query)) {
        
        // Hapus file lama jika ada file baru
        if ($hapus_file_lama && !empty($file_arsip_lama)) {
            $old_file = '../uploads/surat_keluar/' . $file_arsip_lama;
            if (file_exists($old_file)) {
                unlink($old_file);
            }
        }

        $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Surat keluar berhasil diupdate! ✓'];
        header("Location: kelola_surat_keluar.php");
        exit;

    } else {
        // Jika update gagal, hapus file baru yang sudah diupload
        if ($hapus_file_lama && !empty($nama_file_final) && $nama_file_final != $file_arsip_lama) {
            $new_file = '../uploads/surat_keluar/' . $nama_file_final;
            if (file_exists($new_file)) {
                unlink($new_file);
            }
        }
        
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal update: ' . mysqli_error($koneksi)];
        header("Location: edit_surat_keluar.php?id=$id_surat_keluar");
        exit;
    }

} else {
    header("Location: kelola_surat_keluar.php");
    exit;
}
?>