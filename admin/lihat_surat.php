<?php
// 1. Panggil Header Template
include 'layout_header.php';

// 2. Cek apakah ID ada di URL
if (!isset($_GET['id'])) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID surat tidak valid.'];
    header("Location: kelola_surat_masuk.php");
    exit;
}

// 3. Ambil ID dan Ambil Data Surat dari Database
$id_surat = (int)$_GET['id'];
$query = "SELECT sm.*, k.nama_kategori 
          FROM surat_masuk AS sm
          LEFT JOIN kategori AS k ON sm.id_kategori = k.id_kategori
          WHERE sm.id_surat = $id_surat";
$hasil = mysqli_query($koneksi, $query);

if (mysqli_num_rows($hasil) == 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Data surat tidak ditemukan.'];
    header("Location: kelola_surat_masuk.php");
    exit;
}

// 4. Ambil data ke variabel
$data_surat = mysqli_fetch_assoc($hasil);

// 5. Siapkan path file dan ekstensinya
$nama_file = $data_surat['file_arsip'];
$path_file = '../uploads/surat_masuk/' . $nama_file;
$ekstensi_file = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
?>

<!-- Set judul halaman -->
<script>
    document.getElementById('page-title').innerHTML = '<i class="fas fa-file-alt"></i> Detail Surat Masuk';
    document.getElementById('breadcrumb-current').innerHTML = 'Detail Surat';
</script>

<!-- Tombol Kembali -->
<div class="row mb-3">
    <div class="col-md-12">
        <a href="kelola_surat_masuk.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
        <a href="edit_surat_masuk.php?id=<?php echo $id_surat; ?>" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Surat
        </a>
        <a href="<?php echo $path_file; ?>" class="btn btn-success" target="_blank" download>
            <i class="fas fa-download"></i> Download File
        </a>
    </div>
</div>

<div class="row">
    <!-- Detail Surat -->
    <div class="col-md-5">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle"></i> Informasi Surat</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 40%;">Nomor Surat</th>
                        <td>
                            <strong><?php echo htmlspecialchars($data_surat['nomor_surat']); ?></strong>
                        </td>
                    </tr>
                    <tr>
                        <th>Perihal</th>
                        <td><?php echo htmlspecialchars($data_surat['perihal']); ?></td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>
                            <?php 
                            if (empty($data_surat['nama_kategori'])) {
                                echo '<span class="badge badge-secondary">Tidak ada kategori</span>';
                            } else {
                                echo '<span class="badge badge-info">' . htmlspecialchars($data_surat['nama_kategori']) . '</span>';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Pengirim</th>
                        <td><?php echo htmlspecialchars($data_surat['pengirim']); ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Surat</th>
                        <td>
                            <i class="far fa-calendar-alt text-primary"></i> 
                            <?php echo date('d F Y', strtotime($data_surat['tanggal_surat'])); ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Diterima</th>
                        <td>
                            <i class="far fa-calendar-check text-success"></i> 
                            <?php echo date('d F Y', strtotime($data_surat['tanggal_diterima'])); ?>
                        </td>
                    </tr>
                    <tr>
                        <th>File Arsip</th>
                        <td>
                            <span class="badge badge-success">
                                <?php echo strtoupper($ekstensi_file); ?>
                            </span>
                            <?php echo htmlspecialchars($nama_file); ?>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="card-footer">
                <small class="text-muted">
                    <i class="fas fa-clock"></i> 
                    Ditambahkan: <?php echo date('d M Y H:i', strtotime($data_surat['tanggal_diterima'])); ?>
                </small>
            </div>
        </div>
    </div>

    <!-- Preview File -->
    <div class="col-md-7">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-file"></i> Preview File Arsip</h3>
                <div class="card-tools">
                    <a href="<?php echo $path_file; ?>" class="btn btn-tool" target="_blank" title="Buka di Tab Baru">
                        <i class="fas fa-external-link-alt"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php
                // Logika untuk Menampilkan File
                if ($ekstensi_file == 'pdf') {
                    // Tampilkan PDF
                    echo '<embed src="' . $path_file . '" type="application/pdf" style="width: 100%; height: 700px; border: none;">';
                } 
                elseif (in_array($ekstensi_file, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])) {
                    // Tampilkan gambar
                    echo '<div class="text-center p-3" style="background-color: #f4f4f4;">';
                    echo '<img src="' . $path_file . '" alt="File Arsip" class="img-fluid" style="max-height: 700px; border: 1px solid #ddd;">';
                    echo '</div>';
                } 
                else {
                    // File tidak bisa ditampilkan
                    echo '<div class="text-center py-5">';
                    echo '<i class="fas fa-file-download fa-4x text-muted mb-3"></i>';
                    echo '<h5>File tidak dapat ditampilkan di browser</h5>';
                    echo '<p class="text-muted">Format: <strong>' . strtoupper($ekstensi_file) . '</strong></p>';
                    echo '<a href="' . $path_file . '" class="btn btn-primary" target="_blank" download>';
                    echo '<i class="fas fa-download"></i> Download File</a>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Card Aksi Tambahan -->
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-cog"></i> Aksi Lainnya</h3>
            </div>
            <div class="card-body">
                <a href="edit_surat_masuk.php?id=<?php echo $id_surat; ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Surat Ini
                </a>
                <button type="button" class="btn btn-danger" id="btnHapus">
                    <i class="fas fa-trash"></i> Hapus Surat Ini
                </button>
                <a href="kelola_surat_masuk.php" class="btn btn-secondary">
                    <i class="fas fa-list"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Script Hapus dengan SweetAlert -->
<script>
    document.getElementById('btnHapus').addEventListener('click', function() {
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
                window.location.href = 'hapus_surat_masuk.php?id=<?php echo $id_surat; ?>';
            }
        });
    });
</script>

<?php
// Panggil Footer Template
include 'layout_footer.php';
?>