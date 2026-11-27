<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect jika sudah login
if (isset($_SESSION['sudah_login']) && $_SESSION['sudah_login'] === true) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard_admin.php");
        exit;
    } elseif ($_SESSION['role'] == 'staf') {
        header("Location: kassubag/dashboard_kassubag.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem E-Arsip BKAD</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📧</text></svg>">
    
    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- Custom Login CSS -->
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <div class="login-wrapper">
        <div class="login-container">
            <!-- Header -->
            <div class="login-header">
                <div class="logo">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <h2>Sistem E-Arsip Surat</h2>
                <p>BKAD Kabupaten Asahan</p>
            </div>

            <!-- Body -->
            <div class="login-body">
                <form action="login_proses.php" method="POST" id="loginForm" novalidate>
                    <!-- Email Field -->
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> Alamat Email
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   placeholder="contoh: admin@bkad.go.id"
                                   required 
                                   autocomplete="email"
                                   autofocus>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Masukkan password Anda"
                                   required 
                                   autocomplete="current-password">
                            <i class="fas fa-eye password-toggle" 
                               id="togglePassword" 
                               title="Tampilkan password"></i>
                        </div>
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="remember-forgot">
                        <label>
                            <input type="checkbox" name="remember" id="remember">
                            Ingat Saya
                        </label>
                        <a href="#" onclick="showForgotPassword(); return false;">
                            Lupa Password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="login-button" id="loginBtn">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Masuk ke Sistem</span>
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                <i class="fas fa-shield-alt"></i> Secure Login System<br>
                &copy; <?php echo date('Y'); ?> BKAD Kabupaten Asahan. All rights reserved.
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        // Konfigurasi Toastr
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "4000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut",
            "newestOnTop": true
        };

        <?php
        // Tampilkan pesan jika ada
        if (isset($_SESSION['pesan'])) {
            $jenis = $_SESSION['pesan']['jenis'];
            $isi = $_SESSION['pesan']['isi'];

            if ($jenis == 'sukses') {
                echo "toastr.success('" . addslashes(htmlspecialchars($isi, ENT_QUOTES)) . "', 'Berhasil!');";
            } else {
                echo "toastr.error('" . addslashes(htmlspecialchars($isi, ENT_QUOTES)) . "', 'Gagal!');";
            }
            
            unset($_SESSION['pesan']);
        }
        ?>

        // Toggle Password Visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            // Toggle type
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
            
            // Change title
            this.setAttribute('title', type === 'password' ? 'Tampilkan password' : 'Sembunyikan password');
        });

        // Form Submit dengan Loading & Validasi
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const email = emailInput.value.trim();
            const password = passwordInput.value;
            
            // Validasi
            if (!email || !password) {
                e.preventDefault();
                
                if (!email) {
                    emailInput.classList.add('input-error');
                    setTimeout(() => emailInput.classList.remove('input-error'), 500);
                }
                if (!password) {
                    passwordInput.classList.add('input-error');
                    setTimeout(() => passwordInput.classList.remove('input-error'), 500);
                }
                
                toastr.warning('Email dan password harus diisi!', 'Peringatan');
                return false;
            }
            
            // Validasi format email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                emailInput.classList.add('input-error');
                setTimeout(() => emailInput.classList.remove('input-error'), 500);
                toastr.error('Format email tidak valid!', 'Error');
                return false;
            }
            
            // Tampilkan loading
            const loadingOverlay = document.getElementById('loadingOverlay');
            const loginBtn = document.getElementById('loginBtn');
            
            loadingOverlay.classList.add('active');
            loginBtn.disabled = true;
            loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Memproses...</span>';
        });

        // Enter key navigation
        document.getElementById('email').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('password').focus();
            }
        });

        // Forgot Password Alert
        function showForgotPassword() {
            toastr.info('Hubungi administrator untuk reset password:<br><strong>admin@bkad.go.id</strong>', 'Informasi', {
                timeOut: 0,
                extendedTimeOut: 0,
                closeButton: true,
                tapToDismiss: true
            });
        }
    </script>

</body>
</html>