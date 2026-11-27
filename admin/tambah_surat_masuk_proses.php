<?php
/*
File: tambah_surat_masuk_proses.php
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

    // 4. Ambil Data TEKS dari Form dengan Validasi
    $nomor_surat = mysqli_real_escape_string($koneksi, trim($_POST['nomor_surat']));
    $pengirim = mysqli_real_escape_string($koneksi, trim($_POST['pengirim']));
    $perihal = mysqli_real_escape_string($koneksi, trim($_POST['perihal']));
    $tanggal_surat = $_POST['tanggal_surat'];
    $tanggal_diterima = $_POST['tanggal_diterima'];
    $id_admin_penginput = (int)$_POST['id_admin_penginput'];

    // Validasi Input Tidak Boleh Kosong
    if (empty($nomor_surat) || empty($pengirim) || empty($perihal) || empty($tanggal_surat) || empty($tanggal_diterima)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Semua field wajib harus diisi.'];
        header("Location: tambah_surat_masuk.php");
        exit;
    }

    // Validasi Format Tanggal
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_surat) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_diterima)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Format tanggal tidak valid.'];
        header("Location: tambah_surat_masuk.php");
        exit;
    }

    // Cek Duplikasi Nomor Surat
    $cek_duplikat = mysqli_query($koneksi, "SELECT id_surat FROM surat_masuk WHERE nomor_surat = '$nomor_surat'");
    if (mysqli_num_rows($cek_duplikat) > 0) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Nomor surat sudah ada dalam database.'];
        header("Location: tambah_surat_masuk.php");
        exit;
    }

    // Ambil ID Kategori (Opsional)
    if (!empty($_POST['id_kategori'])) {
        $id_kategori = (int)$_POST['id_kategori'];
    } else {
        $id_kategori = "NULL";
    }

    // 5. Validasi File Upload
    if (!isset($_FILES['file_arsip']) || $_FILES['file_arsip']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! File arsip harus di-upload.'];
        header("Location: tambah_surat_masuk.php");
        exit;
    }

    $file_arsip_info = $_FILES['file_arsip'];
    $file_nama = $file_arsip_info['name'];
    $file_tmp_name = $file_arsip_info['tmp_name'];
    $file_size = $file_arsip_info['size'];
    $file_error = $file_arsip_info['error'];

    // 6. Validasi Ukuran File (Max 2MB)
    if ($file_size > 2097152) { // 2MB = 2 * 1024 * 1024 bytes
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Ukuran file terlalu besar (Maksimal 2MB).'];
        header("Location: tambah_surat_masuk.php");
        exit;
    }

    // 7. Validasi Tipe File
    $file_ext_asli = pathinfo($file_nama, PATHINFO_EXTENSION);
    $file_ext_aman = strtolower($file_ext_asli);
    $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

    if (!in_array($file_ext_aman, $allowed_ext)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Tipe file tidak diizinkan. Gunakan PDF, JPG, atau PNG.'];
        header("Location: tambah_surat_masuk.php");
        exit;
    }

    // 8. Validasi MIME Type (Extra Security)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file_tmp_name);
    finfo_close($finfo);
    
    $allowed_mime = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
    if (!in_array($mime_type, $allowed_mime)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal! Tipe MIME file tidak valid.'];
        header("Location: tambah_surat_masuk.php");
        exit;
    }

    // 9. Buat Nama File Baru yang Unik
    $nama_file_baru = uniqid('SM_', true) . '_' . time() . '.' . $file_ext_aman;

    // 10. Tentukan Lokasi Penyimpanan File
    $folder_tujuan = '../uploads/surat_masuk/';
    
    // Cek dan buat folder jika belum ada
    if (!is_dir($folder_tujuan)) {
        mkdir($folder_tujuan, 0755, true);
    }
    
    $file_tujuan = $folder_tujuan . $nama_file_baru;

    // 11. Pindahkan File
    if (move_uploaded_file($file_tmp_name, $file_tujuan)) {
        
        // 12. Simpan data ke Database dengan Prepared Statement
        $stmt = mysqli_prepare($koneksi, 
            "INSERT INTO surat_masuk 
            (nomor_surat, tanggal_surat, tanggal_diterima, pengirim, perihal, id_kategori, file_arsip, id_admin_penginput)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            // Bind parameters (s=string, i=integer)    
            if ($id_kategori === "NULL") {
                mysqli_stmt_bind_param($stmt, "sssssssi", 
                    $nomor_surat, 
                    $tanggal_surat, 
                    $tanggal_diterima, 
                    $pengirim, 
                    $perihal, 
                    $id_kategori_null = null,
                    $nama_file_baru, 
                    $id_admin_penginput
                );
            } else {
                mysqli_stmt_bind_param($stmt, "sssssssi", 
                    $nomor_surat, 
                    $tanggal_surat, 
                    $tanggal_diterima, 
                    $pengirim, 
                    $perihal, 
                    $id_kategori,
                    $nama_file_baru, 
                    $id_admin_penginput
                );
            }

            // Execute query
            if (mysqli_stmt_execute($stmt)) {
                // BERHASIL
                mysqli_stmt_close($stmt);
                $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Surat masuk berhasil ditambahkan! ✓'];
                header("Location: kelola_surat_masuk.php");
                exit;
            } else {
                // Gagal execute
                mysqli_stmt_close($stmt);
                unlink($file_tujuan); // Hapus file yang sudah di-upload
                $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal menyimpan data ke database: ' . mysqli_error($koneksi)];
                header("Location: tambah_surat_masuk.php");
                exit;
            }
        } else {
            // Gagal prepare statement
            unlink($file_tujuan); // Hapus file yang sudah di-upload
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal menyiapkan query database.'];
            header("Location: tambah_surat_masuk.php");
            exit;
        }

    } else {
        // Gagal pindahkan file
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Gagal memindahkan file yang di-upload. Periksa permission folder.'];
        header("Location: tambah_surat_masuk.php");
        exit;
    }

} else {
    // Jika file diakses langsung tanpa POST
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Akses tidak valid.'];
    header("Location: kelola_surat_masuk.php");
    exit;
}
?>