<?php
// 1. Panggil Header Template
include 'layout_header.php';

// 2. Cek apakah ada ID di URL
if (!isset($_GET['id'])) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID user tidak valid.'];
    header("Location: kelola_user.php");
    exit;
}

// 3. Ambil ID dan Ambil Data User dari Database
$id_user_edit = (int)$_GET['id'];
$query = "SELECT nama_lengkap, email, role FROM users WHERE id_user = $id_user_edit";
$hasil = mysqli_query($koneksi, $query);

if (mysqli_num_rows($hasil) == 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Data user tidak ditemukan.'];
    header("Location: kelola_user.php");
    exit;
}

// 4. Ambil data ke variabel
$data_user = mysqli_fetch_assoc($hasil);
?>

<!-- Set judul halaman -->
<script>
    document.getElementById('page-title').innerHTML = '<i class="fas fa-user-edit"></i> Edit Pengguna';
    document.getElementById('breadcrumb-current').innerHTML = 'Edit User';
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

<!-- Form Edit User -->
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-warning card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i> Formulir Edit User
                </h3>
            </div>
            
            <form action="edit_user_proses.php" method="POST" id="formEditUser">
                <div class="card-body">
                    
                    <!-- Hidden Field -->
                    <input type="hidden" name="id_user" value="<?php echo $id_user_edit; ?>">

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
                                   value="<?php echo htmlspecialchars($data_user['nama_lengkap']); ?>" 
                                   required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email (untuk login)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   value="<?php echo htmlspecialchars($data_user['email']); ?>" 
                                   disabled>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Email tidak dapat diubah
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
                                <option value="admin" <?php echo ($data_user['role'] == 'admin') ? 'selected' : ''; ?>>
                                    Admin - Akses Penuh
                                </option>
                                <option value="staff" <?php echo ($data_user['role'] == 'staff') ? 'selected' : ''; ?>>
                                    Staff - Kelola Surat
                                </option>
                                <option value="user" <?php echo ($data_user['role'] == 'user') ? 'selected' : ''; ?>>
                                    User - Lihat Saja
                                </option>
                            </select>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-shield-alt"></i> Pilih role sesuai tanggung jawab pengguna
                        </small>
                    </div>

                    <!-- Password Baru -->
                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Masukkan password baru (minimal 6 karakter)">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-key"></i> 
                            <strong>Kosongkan jika tidak ingin mengubah password.</strong> 
                            Minimal 6 karakter.
                        </small>
                    </div>

                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update Data User
                    </button>
                    <a href="kelola_user.php" class="btn btn-secondary">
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
                <h3 class="card-title"><i class="fas fa-lightbulb"></i> Tips Edit User</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li><strong>Nama Lengkap:</strong> Dapat diubah kapan saja</li>
                    <li><strong>Email:</strong> Tidak dapat diubah untuk keamanan</li>
                    <li><strong>Role:</strong> Pastikan memberikan role yang sesuai</li>
                    <li><strong>Password:</strong> Hanya isi jika ingin mengganti password user</li>
                    <li>Perubahan data akan langsung tersimpan setelah klik Update</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk Toggle Password -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle Show/Hide Password
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle icon
                if (type === 'text') {
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                } else {
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                }
            });
        }

        // Validasi password minimal 6 karakter (jika diisi)
        document.getElementById('formEditUser').addEventListener('submit', function(e) {
            const password = passwordInput.value;
            
            if (password.length > 0 && password.length < 6) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Password Terlalu Pendek',
                    text: 'Password minimal 6 karakter',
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