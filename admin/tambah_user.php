<?php
// 1. Panggil Header Template
include 'layout_header.php';

// 2. Cek akses - hanya admin yang bisa tambah user
if ($_SESSION['role'] !== 'admin') {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Anda tidak memiliki akses ke halaman ini.'];
    header("Location: dashboard.php");
    exit;
}
?>

<!-- Set judul halaman -->
<script>
    document.getElementById('page-title').innerHTML = '<i class="fas fa-user-plus"></i> Tambah Pengguna';
    document.getElementById('breadcrumb-current').innerHTML = 'Tambah User';
</script>

<?php
// Tampilkan Flash Message
if (isset($_SESSION['pesan'])) {
    $class_bootstrap = ($_SESSION['pesan']['jenis'] == 'sukses') ? 'alert alert-success' : 'alert alert-danger';
    echo '<div class="' . $class_bootstrap . ' alert-dismissible fade show" role="alert">';
    echo '<i class="icon fas fa-' . ($_SESSION['pesan']['jenis'] == 'sukses' ? 'check' : 'ban') . '"></i> ';
    echo htmlspecialchars($_SESSION['pesan']['isi']);
    echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
    echo '<span aria-hidden="true">&times;</span></button></div>';
    unset($_SESSION['pesan']);
}
?>

<!-- Tombol Kembali -->
<div class="row mb-3">
    <div class="col-md-12">
        <a href="kelola_user.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>
</div>

<!-- Form Tambah User -->
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-plus-circle"></i> Formulir Tambah User Baru
                </h3>
            </div>
            
            <form action="tambah_user_proses.php" method="POST" id="formTambahUser">
                <div class="card-body">

                    <!-- Nama Lengkap -->
                    <div class="form-group">
                        <label for="nama_lengkap">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" 
                                   class="form-control" 
                                   id="nama_lengkap" 
                                   name="nama_lengkap" 
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Contoh: Ahmad Fauzi
                        </small>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">
                            Email (untuk login) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   placeholder="contoh@email.com"
                                   required>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Email harus unik dan belum terdaftar
                        </small>
                    </div>

                    <!-- Role -->
                    <div class="form-group">
                        <label for="role">
                            Role (Peran) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                            </div>
                            <select class="form-control" id="role" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin (Operator) - Full Akses</option>
                                <option value="kasubbag">Kasubbag - View Only</option>
                            </select>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-shield-alt"></i> Admin: Kelola surat | Kasubbag: Hanya lihat & cetak
                        </small>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">
                            Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Minimal 6 karakter"
                                   required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-key"></i> Password minimal 6 karakter
                        </small>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="form-group">
                        <label for="password_konfirmasi">
                            Konfirmasi Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_konfirmasi" 
                                   name="password_konfirmasi" 
                                   placeholder="Ulangi password"
                                   required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" id="togglePasswordKonfirmasi">
                                    <i class="fas fa-eye" id="eyeIconKonfirmasi"></i>
                                </button>
                            </div>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Ketik ulang password untuk konfirmasi
                        </small>
                    </div>

                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan User
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset Form
                    </button>
                    <a href="kelola_user.php" class="btn btn-default float-right">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
        <!-- /.card -->
    </div>
</div>

<!-- Info Card -->
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-info collapsed-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-lightbulb"></i> Tips Menambah User</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li><strong>Role Admin:</strong> Untuk pegawai yang mengelola surat masuk/keluar sehari-hari</li>
                    <li><strong>Role Kasubbag:</strong> Untuk Kepala Sub Bagian yang hanya monitoring</li>
                    <li><strong>Email:</strong> Gunakan email yang valid dan mudah diingat</li>
                    <li><strong>Password:</strong> Gunakan kombinasi huruf dan angka untuk keamanan</li>
                    <li>User baru dapat langsung login setelah data tersimpan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk Toggle Password & Validasi -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle Show/Hide Password
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        const togglePasswordKonfirmasi = document.getElementById('togglePasswordKonfirmasi');
        const passwordKonfirmasiInput = document.getElementById('password_konfirmasi');
        const eyeIconKonfirmasi = document.getElementById('eyeIconKonfirmasi');
        
        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                if (type === 'text') {
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                } else {
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                }
            });
        }
        
        if (togglePasswordKonfirmasi) {
            togglePasswordKonfirmasi.addEventListener('click', function() {
                const type = passwordKonfirmasiInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordKonfirmasiInput.setAttribute('type', type);
                
                if (type === 'text') {
                    eyeIconKonfirmasi.classList.remove('fa-eye');
                    eyeIconKonfirmasi.classList.add('fa-eye-slash');
                } else {
                    eyeIconKonfirmasi.classList.remove('fa-eye-slash');
                    eyeIconKonfirmasi.classList.add('fa-eye');
                }
            });
        }

        // Validasi form
        document.getElementById('formTambahUser').addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const passwordKonfirmasi = passwordKonfirmasiInput.value;
            
            // Validasi panjang password
            if (password.length < 6) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Password Terlalu Pendek',
                    text: 'Password minimal 6 karakter',
                    confirmButtonText: 'OK'
                });
                return false;
            }
            
            // Validasi password match
            if (password !== passwordKonfirmasi) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Password Tidak Cocok',
                    text: 'Password dan Konfirmasi Password harus sama',
                    confirmButtonText: 'OK'
                });
                return false;
            }
        });
    });
</script>

<?php
// Panggil Footer Template
include 'layout_footer.php';
?>