<?php
// 1. Panggil Header Template
include 'layout_header.php';

// 2. Logika Pencarian & Filter
$search_query = ""; 
$id_kategori_filter = "";
$where_clauses = []; 

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $search_query = mysqli_real_escape_string($koneksi, $_GET['q']);
    $where_clauses[] = " (sm.nomor_surat LIKE '%$search_query%' 
                         OR sm.perihal LIKE '%$search_query%' 
                         OR sm.pengirim LIKE '%$search_query%'
                         OR k.nama_kategori LIKE '%$search_query%') ";
}

if (isset($_GET['kategori_id']) && !empty($_GET['kategori_id'])) {
    $id_kategori_filter = (int)$_GET['kategori_id'];
    $where_clauses[] = " sm.id_kategori = $id_kategori_filter ";
}

$search_sql = "";
if (!empty($where_clauses)) {
    $search_sql = " WHERE " . implode(" AND ", $where_clauses);
}

// 3. Query SQL (LEFT JOIN)
$query = "SELECT 
            sm.id_surat, sm.nomor_surat, sm.perihal, sm.pengirim, 
            sm.tanggal_surat, sm.tanggal_diterima, k.nama_kategori
          FROM surat_masuk AS sm
          LEFT JOIN kategori AS k ON sm.id_kategori = k.id_kategori
          $search_sql 
          ORDER BY sm.tanggal_diterima DESC";
$hasil = mysqli_query($koneksi, $query);
if (!$hasil) {
    die("Query GAGAL: " . mysqli_error($koneksi));
}

// 4. Ambil data Kategori untuk Dropdown Filter
$query_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$hasil_kategori = mysqli_query($koneksi, $query_kategori);
?>

<!-- Set judul halaman -->
<script>
    document.getElementById('page-title').innerHTML = '<i class="fas fa-inbox"></i> Kelola Surat Masuk';
    document.getElementById('breadcrumb-current').innerHTML = 'Surat Masuk';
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

<!-- Tombol Tambah & Filter -->
<div class="row mb-3">
    <div class="col-md-12">
        <a href="tambah_surat_masuk.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Surat Masuk
        </a>
    </div>
</div>

<!-- Card Filter & Search -->
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-filter"></i> Pencarian & Filter</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <form action="kelola_surat_masuk.php" method="GET">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-control">
                            <option value="">-- Semua Kategori --</option>
                            <?php
                            mysqli_data_seek($hasil_kategori, 0); // Reset pointer
                            while ($row_kategori = mysqli_fetch_assoc($hasil_kategori)) {
                                $selected = ($id_kategori_filter == $row_kategori['id_kategori']) ? 'selected' : '';
                                echo '<option value="' . $row_kategori['id_kategori'] . '" ' . $selected . '>';
                                echo htmlspecialchars($row_kategori['nama_kategori']);
                                echo '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Kata Kunci</label>
                        <input type="text" name="q" class="form-control" 
                               placeholder="Cari nomor surat, perihal, atau pengirim..." 
                               value="<?php echo htmlspecialchars($search_query); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-info btn-block">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                </div>
            </div>
        </form>
        
        <?php if (!empty($search_query) || !empty($id_kategori_filter)) { ?>
        <div class="text-center mt-2">
            <a href="kelola_surat_masuk.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-redo"></i> Reset Filter
            </a>
        </div>
        <?php } ?>
    </div>
</div>

<!-- Card Tabel Data -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list"></i> Daftar Surat Masuk</h3>
        <div class="card-tools">
            <span class="badge badge-primary">
                Total: <?php echo mysqli_num_rows($hasil); ?> Surat
            </span>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped text-nowrap">
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th>No. Surat</th>
                    <th>Perihal</th>
                    <th>Kategori</th>
                    <th>Pengirim</th>
                    <th>Tgl. Surat</th>
                    <th>Tgl. Diterima</th>
                    <th style="width: 200px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($hasil) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($hasil)) {
                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($row['nomor_surat']); ?></strong>
                        </td>
                        <td>
                            <?php 
                            $perihal = $row['perihal'];
                            if (strlen($perihal) > 50) {
                                echo htmlspecialchars(substr($perihal, 0, 50)) . '...';
                            } else {
                                echo htmlspecialchars($perihal);
                            }
                            ?>
                        </td>
                        <td>
                            <?php 
                            if (empty($row['nama_kategori'])) {
                                echo '<span class="badge badge-secondary">Tidak ada kategori</span>';
                            } else {
                                echo '<span class="badge badge-info">' . htmlspecialchars($row['nama_kategori']) . '</span>';
                            }
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['pengirim']); ?></td>
                        <td>
                            <small>
                                <i class="far fa-calendar-alt"></i> 
                                <?php echo date('d/m/Y', strtotime($row['tanggal_surat'])); ?>
                            </small>
                        </td>
                        <td>
                            <small>
                                <i class="far fa-calendar-check"></i> 
                                <?php echo date('d/m/Y', strtotime($row['tanggal_diterima'])); ?>
                            </small>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="lihat_surat.php?id=<?php echo $row['id_surat']; ?>" 
                                   class="btn btn-info btn-sm" 
                                   title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit_surat_masuk.php?id=<?php echo $row['id_surat']; ?>" 
                                   class="btn btn-warning btn-sm" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="hapus_surat_masuk.php?id=<?php echo $row['id_surat']; ?>" 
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
                } else {
                    // Pesan jika tidak ada data
                    if (!empty($search_query) || !empty($id_kategori_filter)) {
                ?>
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5>Data tidak ditemukan</h5>
                            <p class="text-muted">Tidak ada surat yang sesuai dengan filter pencarian.</p>
                            <a href="kelola_surat_masuk.php" class="btn btn-primary btn-sm">
                                <i class="fas fa-list"></i> Lihat Semua Surat
                            </a>
                        </td>
                    </tr>
                <?php
                    } else {
                ?>
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5>Belum Ada Data</h5>
                            <p class="text-muted">Belum ada surat masuk yang tersimpan.</p>
                            <a href="tambah_surat_masuk.php" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Tambah Surat Masuk
                            </a>
                        </td>
                    </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

<!-- SweetAlert untuk Konfirmasi Hapus -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tombolHapus = document.querySelectorAll('.btn-hapus');
        
        tombolHapus.forEach(tombol => {
            tombol.addEventListener('click', function(event) {
                event.preventDefault();
                const linkHapus = this.href;
                
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Data surat dan file arsipnya akan dihapus permanen!",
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