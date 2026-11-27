<?php
// 1. Panggil Header Template
include 'layout_header.php';

// 2. Cek apakah ada ID di URL
if (!isset($_GET['id'])) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID surat tidak valid.'];
    header("Location: kelola_surat_keluar.php");
    exit;
}

// 3. Ambil ID dan Ambil Data Surat dari Database
$id_surat_keluar = (int)$_GET['id'];
$query = "SELECT * FROM surat_keluar WHERE id_surat_keluar = $id_surat_keluar";
$hasil = mysqli_query($koneksi, $query);

if (mysqli_num_rows($hasil) == 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Data surat tidak ditemukan.'];
    header("Location: kelola_surat_keluar.php");
    exit;
}
$data_surat = mysqli_fetch_assoc($hasil);

// 4. Ambil data Kategori untuk Dropdown
$query_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$hasil_kategori = mysqli_query($koneksi, $query_kategori);
?>

<!-- Set judul halaman -->
<script>
    document.getElementById('page-title').innerHTML = '<i class="fas fa-edit"></i> Edit Surat Keluar';
    document.getElementById('breadcrumb-current').innerHTML = 'Edit Surat';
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
        <a href="kelola_surat_keluar.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
        <a href="lihat_surat_keluar.php?id=<?php echo $id_surat_keluar; ?>" class="btn btn-info">
            <i class="fas fa-eye"></i> Lihat Detail
        </a>
    </div>
</div>

<!-- Form Edit -->
<div class="row">
    <div class="col-md-12">
        <div class="card card-warning card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i> Formulir Edit Surat Keluar
                </h3>
            </div>
            
            <form action="edit_surat_keluar_proses.php" method="POST" enctype="multipart/form-data">
                <div class="card-body">
                    
                    <!-- Hidden Fields -->
                    <input type="hidden" name="id_surat_keluar" value="<?php echo $data_surat['id_surat_keluar']; ?>">
                    <input type="hidden" name="file_arsip_lama" value="<?php echo htmlspecialchars($data_surat['file_arsip']); ?>">

                    <div class="row">
                        <!-- Nomor Surat -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nomor_surat">
                                    Nomor Surat <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                    </div>
                                    <input type="text" 
                                           class="form-control" 
                                           id="nomor_surat" 
                                           name="nomor_surat" 
                                           placeholder="Contoh: 001/SK/2024"
                                           value="<?php echo htmlspecialchars($data_surat['nomor_surat']); ?>" 
                                           required>
                                </div>
                            </div>
                        </div>

                        <!-- Tujuan Surat -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tujuan_surat">
                                    Tujuan Surat <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-building"></i></span>
                                    </div>
                                    <input type="text" 
                                           class="form-control" 
                                           id="tujuan_surat" 
                                           name="tujuan_surat" 
                                           placeholder="Nama instansi/perorangan tujuan"
                                           value="<?php echo htmlspecialchars($data_surat['tujuan_surat']); ?>" 
                                           required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Perihal -->
                    <div class="form-group">
                        <label for="perihal">
                            Perihal <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" 
                                  id="perihal" 
                                  name="perihal" 
                                  rows="4" 
                                  placeholder="Tuliskan perihal atau isi singkat surat..."
                                  required><?php echo htmlspecialchars($data_surat['perihal']); ?></textarea>
                    </div>

                    <div class="row">
                        <!-- Kategori -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_kategori">Kategori</label>
                                <select class="form-control" id="id_kategori" name="id_kategori">
                                    <option value="">-- Pilih Kategori (Opsional) --</option>
                                    <?php
                                    while ($row_kategori = mysqli_fetch_assoc($hasil_kategori)) {
                                        $selected = ($data_surat['id_kategori'] == $row_kategori['id_kategori']) ? 'selected' : '';
                                        echo '<option value="' . $row_kategori['id_kategori'] . '" ' . $selected . '>';
                                        echo htmlspecialchars($row_kategori['nama_kategori']);
                                        echo '</option>';
                                    }
                                    ?>
                                </select>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Contoh: Undangan, Perjalanan Dinas, Pemberitahuan
                                </small>
                            </div>
                        </div>

                        <!-- Tanggal Surat -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal_surat">
                                    Tanggal Surat <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                    </div>
                                    <input type="date" 
                                           class="form-control" 
                                           id="tanggal_surat" 
                                           name="tanggal_surat" 
                                           value="<?php echo htmlspecialchars($data_surat['tanggal_surat']); ?>" 
                                           required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- File Arsip Saat Ini -->
                    <div class="alert alert-info">
                        <h5><i class="icon fas fa-file"></i> File Arsip Saat Ini:</h5>
                        <a href="../uploads/surat_keluar/<?php echo htmlspecialchars($data_surat['file_arsip']); ?>" 
                           target="_blank" 
                           class="btn btn-sm btn-info">
                            <i class="fas fa-download"></i> <?php echo htmlspecialchars($data_surat['file_arsip']); ?>
                        </a>
                    </div>

                    <!-- Upload File Baru -->
                    <div class="form-group">
                        <label for="file_arsip">
                            <i class="fas fa-upload"></i> Upload File Arsip Baru (Opsional)
                        </label>
                        <div class="custom-file">
                            <input type="file" 
                                   class="custom-file-input" 
                                   id="file_arsip" 
                                   name="file_arsip" 
                                   accept=".pdf,.jpg,.jpeg,.png">
                            <label class="custom-file-label" for="file_arsip">Pilih file baru...</label>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Format: PDF, JPG, PNG. Maksimal: 2MB. 
                            <strong>Kosongkan jika tidak ingin mengubah file.</strong>
                        </small>
                    </div>

                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update Surat
                    </button>
                    <a href="kelola_surat_keluar.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <a href="lihat_surat_keluar.php?id=<?php echo $id_surat_keluar; ?>" class="btn btn-info float-right">
                        <i class="fas fa-eye"></i> Preview Surat
                    </a>
                </div>
            </form>
        </div>
        <!-- /.card -->
    </div>
</div>

<!-- Script untuk Custom File Input -->
<script>
    // Update label file input saat file dipilih
    document.getElementById('file_arsip').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih file baru...';
        const label = e.target.nextElementSibling;
        label.textContent = fileName;
    });

    // Validasi ukuran file
    document.querySelector('form').addEventListener('submit', function(e) {
        const fileInput = document.getElementById('file_arsip');
        if (fileInput.files.length > 0) {
            const fileSize = fileInput.files[0].size / 1024 / 1024; // dalam MB
            if (fileSize > 2) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'File Terlalu Besar',
                    text: 'Ukuran file maksimal adalah 2MB',
                    confirmButtonText: 'OK'
                });
                return false;
            }
        }
    });
</script>

<?php
// Panggil Footer Template
include 'layout_footer.php';
?>