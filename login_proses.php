<?php
session_start();
include 'koneksi.php';

// Mode debug - SET FALSE setelah berhasil
$debug_mode = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = $_POST['password'];

    // Validasi input kosong
    if (empty($email) || empty($password)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Email dan password harus diisi!'];
        header("Location: login.php");
        exit;
    }

    // Query ambil user berdasarkan email
    $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $hasil = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($hasil) == 1) {
        $user = mysqli_fetch_assoc($hasil);
        
        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            
            // Set session login
            $_SESSION['sudah_login'] = true;
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role']; // ← PENTING: Set role!
            
            // Redirect berdasarkan role
            if ($user['role'] == 'admin') {
                $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Selamat datang, Admin!'];
                header("Location: admin/dashboard_admin.php");
                exit;
            } 
            elseif ($user['role'] == 'staf') {
                $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Selamat datang, Kassubag!'];
                header("Location: kassubag/dashboard_kassubag.php");
                exit;
            }
            elseif ($user['role'] == 'pimpinan') {
                $_SESSION['pesan'] = ['jenis' => 'sukses', 'isi' => 'Selamat datang, Pimpinan!'];
                header("Location: pimpinan/dashboard_pimpinan.php");
                exit;
            }
            else {
                // Role tidak dikenali
                session_destroy();
                $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Role tidak valid!'];
                header("Location: login.php");
                exit;
            }
            
        } else {
            // Password salah
            $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Password salah!'];
            header("Location: login.php");
            exit;
        }
        
    } else {
        // Email tidak ditemukan
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Email tidak terdaftar!'];
        header("Location: login.php");
        exit;
    }
    
} else {
    // Bukan POST request
    header("Location: login.php");
    exit;
}
?>