<?php
// 1. Panggil Header Template
include 'layout_header.php';

// 2. Query untuk ambil data user
$query = "SELECT id_user, nama_lengkap, email, role FROM users ORDER BY nama_lengkap ASC";
$hasil = mysqli_query($koneksi, $query);

if (!$hasil) {
    die("Query GAGAL: " . mysqli_error($koneksi));
}
?>

<!-- Set judul halaman -->
<script>
    document.getElementById('page-title').innerHTML = '<i class="fas fa-users"></i> Kelola Pengguna';
    document.getElementById('breadcrumb-current').innerHTML = 'Pengguna';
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

<!-- Tombol Tambah User -->
<div class="row mb-3">
    <div class="col-md-12">
        <a href="tambah_user.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah User Baru
        </a>
    </div>
</div>

<!-- Card Tabel User -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list"></i> Daftar Pengguna</h3>
                <div class="card-tools">
                    <span class="badge badge-primary">
                        Total: <?php echo mysqli_num_rows($hasil); ?> User
                    </span>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped text-nowrap">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No.</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th style="width: 120px;">Role</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($hasil) == 0) {
                        ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                    <h5>Belum Ada Data User</h5>
                                    <p class="text-muted">Silakan tambahkan user baru.</p>
                                    <a href="tambah_user.php" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> Tambah User
                                    </a>
                                </td>
                            </tr>
                        <?php
                        } else {
                            while ($row = mysqli_fetch_assoc($hasil)) {
                                // Tentukan badge role
                                $badge_class = 'badge-secondary';
                                $icon_role = 'fa-user';
                                
                                if ($row['role'] == 'admin') {
                                    $badge_class = 'badge-danger';
                                    $icon_role = 'fa-user-shield';
                                } elseif ($row['role'] == 'staff') {
                                    $badge_class = 'badge-info';
                                    $icon_role = 'fa-user-tie';
                                }
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong>
                                </td>
                                <td>
                                    <i class="fas fa-envelope text-muted"></i> 
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </td>
                                <td>
                                    <span class="badge <?php echo $badge_class; ?>">
                                        <i class="fas <?php echo $icon_role; ?>"></i> 
                                        <?php echo ucfirst(htmlspecialchars($row['role'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="edit_user.php?id=<?php echo $row['id_user']; ?>" 
                                           class="btn btn-warning btn-sm" 
                                           title="Edit User">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="hapus_user.php?id=<?php echo $row['id_user']; ?>" 
                                           class="btn btn-danger btn-sm btn-hapus" 
                                           title="Hapus User">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Info Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card card-info collapsed-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-lightbulb"></i> Informasi Role Pengguna</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li><strong>Admin:</strong> Memiliki akses penuh ke semua fitur sistem</li>
                    <li><strong>Staff:</strong> Dapat mengelola surat masuk dan keluar</li>
                    <li><strong>User:</strong> Hanya dapat melihat data surat</li>
                    <li>Pastikan untuk memberikan role yang sesuai dengan tanggung jawab pengguna</li>
                    <li>Minimal harus ada 1 user dengan role Admin</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Script Konfirmasi Hapus -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tombolHapus = document.querySelectorAll('.btn-hapus');
        
        tombolHapus.forEach(tombol => {
            tombol.addEventListener('click', function(event) {
                event.preventDefault();
                const linkHapus = this.href;
                
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Data user ini akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                    cancelButtonText: '<i class="fas fa-times"></i> Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = linkHapus;
                    }
                });
            });
        });
    });
</script>

<?php
// Panggil Footer Template
include 'layout_footer.php';
?>