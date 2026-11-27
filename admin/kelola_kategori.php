<?php
// 1. Panggil Header Template
include 'layout_header.php';

// 2. Cek apakah ada mode edit
$mode_edit = false;
$data_edit = null;

if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $id_kategori_edit = (int)$_GET['edit'];
    $query_edit = "SELECT * FROM kategori WHERE id_kategori = $id_kategori_edit";
    $hasil_edit = mysqli_query($koneksi, $query_edit);
    
    if (mysqli_num_rows($hasil_edit) > 0) {
        $mode_edit = true;
        $data_edit = mysqli_fetch_assoc($hasil_edit);
    }
}

// 3. Ambil semua data kategori untuk ditampilkan di tabel
$query = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$hasil = mysqli_query($koneksi, $query);

if (!$hasil) {
    die("Query GAGAL: " . mysqli_error($koneksi));
}
?>

<!-- Set judul halaman -->
<script>
    document.getElementById('page-title').innerHTML = '<i class="fas fa-tags"></i> Kelola Kategori Surat';
    document.getElementById('breadcrumb-current').innerHTML = 'Kategori';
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

<div class="row">
    <!-- Form Tambah/Edit Kategori -->
    <div class="col-md-4">
        <div class="card <?php echo $mode_edit ? 'card-warning' : 'card-primary'; ?> card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas <?php echo $mode_edit ? 'fa-edit' : 'fa-plus-circle'; ?>"></i> 
                    <?php echo $mode_edit ? 'Edit Kategori' : 'Tambah Kategori Baru'; ?>
                </h3>
            </div>
            
            <form action="<?php echo $mode_edit ? 'edit_kategori_proses.php' : 'tambah_kategori_proses.php'; ?>" 
                  method="POST">
                <div class="card-body">
                    
                    <?php if ($mode_edit) : ?>
                    <input type="hidden" name="id_kategori" value="<?php echo $data_edit['id_kategori']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="nama_kategori">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-tag"></i></span>
                            </div>
                            <input type="text" 
                                   class="form-control" 
                                   id="nama_kategori" 
                                   name="nama_kategori" 
                                   placeholder="Contoh: Undangan, Surat Tugas, Internal"
                                   value="<?php echo $mode_edit ? htmlspecialchars($data_edit['nama_kategori']) : ''; ?>" 
                                   required>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Nama kategori untuk mengelompokkan surat
                        </small>
                    </div>

                </div>
                <div class="card-footer">
                    <button type="submit" class="btn <?php echo $mode_edit ? 'btn-warning' : 'btn-primary'; ?>">
                        <i class="fas fa-save"></i> <?php echo $mode_edit ? 'Update' : 'Simpan'; ?> Kategori
                    </button>
                    
                    <?php if ($mode_edit) : ?>
                    <a href="kelola_kategori.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Info Card -->
        <div class="card card-info collapsed-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-lightbulb"></i> Informasi</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Kategori digunakan untuk mengelompokkan surat</li>
                    <li>Kategori bersifat opsional pada surat</li>
                    <li>Menghapus kategori tidak akan menghapus suratnya</li>
                    <li>Surat yang kategorinya dihapus akan menjadi tanpa kategori</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list"></i> Daftar Kategori</h3>
                <div class="card-tools">
                    <span class="badge badge-primary">
                        Total: <?php echo mysqli_num_rows($hasil); ?> Kategori
                    </span>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped text-nowrap">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No.</th>
                            <th>Nama Kategori</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($hasil) == 0) {
                        ?>
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                                    <h5>Belum Ada Kategori</h5>
                                    <p class="text-muted">Silakan tambahkan kategori baru menggunakan form di samping.</p>
                                </td>
                            </tr>
                        <?php
                        } else {
                            while ($row = mysqli_fetch_assoc($hasil)) {
                                $is_editing = ($mode_edit && $data_edit['id_kategori'] == $row['id_kategori']);
                        ?>
                            <tr <?php echo $is_editing ? 'class="table-warning"' : ''; ?>>
                                <td><?php echo $no; ?></td>
                                <td>
                                    <?php if ($is_editing) echo '<i class="fas fa-edit text-warning"></i> '; ?>
                                    <strong><?php echo htmlspecialchars($row['nama_kategori']); ?></strong>
                                    <?php if ($is_editing) echo ' <span class="badge badge-warning">Sedang Diedit</span>'; ?>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="kelola_kategori.php?edit=<?php echo $row['id_kategori']; ?>" 
                                           class="btn btn-warning btn-sm" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="hapus_kategori.php?id=<?php echo $row['id_kategori']; ?>" 
                                           class="btn btn-danger btn-sm btn-hapus" 
                                           title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php
                                $no++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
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
                    text: "Menghapus kategori ini tidak akan menghapus suratnya, tapi akan mengosongkan kategori surat tersebut.",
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