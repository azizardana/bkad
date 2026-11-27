<?php
/*
File: edit_surat_masuk_proses.php
VERSI 3.0 - Improved Security & Error Handling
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

    // 4. Ambil Data dari Form
    $id_surat = (int)$_POST['id_surat'];
    $nomor_surat = mysqli_real_escape_string($koneksi, trim($_POST['nomor_surat']));
    $pengirim = mysqli_real_escape_string($koneksi, trim($_POST['pengirim']));
    $perihal = mysqli_real_escape_string($koneksi, trim($_POST['perihal']));
    $tanggal_surat = $_POST['tanggal_surat'];
    $tanggal_diterima = $_POST['tanggal_diterima'];
    $file_arsip_lama = $_POST['file_arsip_lama'];

    // Validasi Input Tidak Boleh Kosong
    if (empty($nomor_surat) || empty($pengirim) || empty($perihal) || empty($tanggal_surat) || empty($tanggal_diterima)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Semua field wajib harus diisi.'];
        header("Location: edit_surat_masuk.php?id=$id_surat");
        exit;
    }

    // Validasi Format Tanggal
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_surat) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_diterima)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Format tanggal tidak valid.'];
        header("Location: edit_surat_masuk.php?id=$id_surat");
        exit;
    }

    // Cek Duplikasi Nomor Surat (kecuali surat yang sedang diedit)
    $cek_duplikat = mysqli_query($koneksi, 
        "SELECT id_surat FROM surat_masuk WHERE nomor_surat = '$nomor_surat' AND id_surat != $id_surat"
    );
    if (mysqli_num_rows($cek_duplikat) > 0) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Nomor surat sudah digunakan surat lain.'];
        header("Location: edit_surat_masuk.php?id=$id_surat");
        exit;
    }

    // Ambil ID Kategori (Opsional)
    if (!empty($_POST['id_kategori'])) {
        $id_kategori = (int)$_POST['id_kategori'];
        $set_kategori = "id_kategori = $id_kategori";
    } else {
        $set_kategori = "id_kategori = NULL";
    }

    // 5. CEK APAKAH ADA FILE BARU YANG DI-UPLOAD
    $nama_file_final = $file_arsip_lama; // Default: pakai file lama
    $hapus_file_lama = false;

    if (isset($_FILES['file_arsip']) && $_FILES['file_arsip']['error'] === UPLOAD_ERR_OK) {
        
        $file_arsip_info = $_FILES['file_arsip'];
        $file_nama = $file_arsip_info['name'];
        $file_tmp_name = $file_arsip_info['tmp_name'];
        $file_size = $file_arsip_info['size'];

        // Validasi Ukuran File (Max 2MB)
        if ($file_size > 2097152) {
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Ukuran file terlalu besar (Maksimal 2MB).'];
            header("Location: edit_surat_masuk.php?id=$id_surat");
            exit;
        }

        // Validasi Tipe File
        $file_ext_asli = pathinfo($file_nama, PATHINFO_EXTENSION);
        $file_ext_aman = strtolower($file_ext_asli);
        $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

        if (!in_array($file_ext_aman, $allowed_ext)) {
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Tipe file tidak diizinkan. Gunakan PDF, JPG, atau PNG.'];
            header("Location: edit_surat_masuk.php?id=$id_surat");
            exit;
        }

        // Validasi MIME Type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file_tmp_name);
        finfo_close($finfo);
        
        $allowed_mime = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($mime_type, $allowed_mime)) {
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Tipe MIME file tidak valid.'];
            header("Location: edit_surat_masuk.php?id=$id_surat");
            exit;
        }

        // Buat Nama File Baru
        $nama_file_baru = uniqid('SM_', true) . '_' . time() . '.' . $file_ext_aman;
        $folder_tujuan = '../uploads/surat_masuk/';
        
        if (!is_dir($folder_tujuan)) {
            mkdir($folder_tujuan, 0755, true);
        }
        
        $file_tujuan = $folder_tujuan . $nama_file_baru;

        // Pindahkan File Baru
        if (move_uploaded_file($file_tmp_name, $file_tujuan)) {
            $nama_file_final = $nama_file_baru;
            $hapus_file_lama = true; // Tandai untuk hapus file lama
        } else {
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal memindahkan file baru.'];
            header("Location: edit_surat_masuk.php?id=$id_surat");
            exit;
        }
    }

    // 6. UPDATE DATA KE DATABASE
    $query = "UPDATE surat_masuk SET 
                nomor_surat = '$nomor_surat',
                pengirim = '$pengirim',
                perihal = '$perihal',
                tanggal_surat = '$tanggal_surat',
                tanggal_diterima = '$tanggal_diterima',
                $set_kategori,
                file_arsip = '$nama_file_final'
              WHERE id_surat = $id_surat";

    if (mysqli_query($koneksi, $query)) {
        
        // Jika berhasil update DAN ada file baru, hapus file lama
        if ($hapus_file_lama && !empty($file_arsip_lama)) {
            $path_file_lama = '../uploads/surat_masuk/' . $file_arsip_lama;
            if (file_exists($path_file_lama)) {
                unlink($path_file_lama);
            }
        }

        $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Surat masuk berhasil diupdate! ✓'];
        header("Location: kelola_surat_masuk.php");
        exit;

    } else {
        // Jika gagal update, hapus file baru (jika ada)
        if ($hapus_file_lama && !empty($nama_file_baru)) {
            $path_file_baru = '../uploads/surat_masuk/' . $nama_file_baru;
            if (file_exists($path_file_baru)) {
                unlink($path_file_baru);
            }
        }

        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal mengupdate data: ' . mysqli_error($koneksi)];
        header("Location: edit_surat_masuk.php?id=$id_surat");
        exit;
    }

} else {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Akses tidak valid.'];
    header("Location: kelola_surat_masuk.php");
    exit;
}
?>