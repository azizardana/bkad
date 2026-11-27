<?php
// 1. Panggil Header Template
include 'layout_header.php';

// 2. Ambil ID admin yang sedang login
$id_admin_penginput = $_SESSION['id_user'];

// 3. Ambil data Kategori untuk Dropdown
$query_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$hasil_kategori = mysqli_query($koneksi, $query_kategori);
?>

<!-- Set judul halaman -->
<script>
    document.getElementById('page-title').innerHTML = '<i class="fas fa-plus"></i> Tambah Surat Masuk';
    document.getElementById('breadcrumb-current').innerHTML = 'Tambah Surat';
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
        <a href="kelola_surat_masuk.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>
</div>

<!-- Form Tambah -->
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-plus-circle"></i> Formulir Tambah Surat Masuk
                </h3>
            </div>
            
            <form action="tambah_surat_masuk_proses.php" method="POST" enctype="multipart/form-data" id="formTambahSurat">
                <div class="card-body">
                    
                    <!-- Hidden Field -->
                    <input type="hidden" name="id_admin_penginput" value="<?php echo $id_admin_penginput; ?>">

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
                                           placeholder="Contoh: 001/SM/2024"
                                           required>
                                </div>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Format: Nomor/Kode/Tahun
                                </small>
                            </div>
                        </div>

                        <!-- Pengirim -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pengirim">
                                    Pengirim Surat <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" 
                                           class="form-control" 
                                           id="pengirim" 
                                           name="pengirim" 
                                           placeholder="Nama instansi/perorangan pengirim"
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
                                  required></textarea>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Jelaskan secara singkat isi surat
                        </small>
                    </div>

                    <div class="row">
                        <!-- Kategori -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="id_kategori">Kategori</label>
                                <select class="form-control" id="id_kategori" name="id_kategori">
                                    <option value="">-- Pilih Kategori (Opsional) --</option>
                                    <?php
                                    while ($row_kategori = mysqli_fetch_assoc($hasil_kategori)) {
                                        echo '<option value="' . $row_kategori['id_kategori'] . '">';
                                        echo htmlspecialchars($row_kategori['nama_kategori']);
                                        echo '</option>';
                                    }
                                    ?>
                                </select>
                                <small class="form-text text-muted">
                                    <i class="fas fa-tags"></i> Opsional, untuk mengelompokkan surat
                                </small>
                            </div>
                        </div>

                        <!-- Tanggal Surat -->
                        <div class="col-md-4">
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
                                           value="<?php echo date('Y-m-d'); ?>"
                                           required>
                                </div>
                            </div>
                        </div>

                        <!-- Tanggal Diterima -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tanggal_diterima">
                                    Tanggal Diterima <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                    </div>
                                    <input type="date" 
                                           class="form-control" 
                                           id="tanggal_diterima" 
                                           name="tanggal_diterima" 
                                           value="<?php echo date('Y-m-d'); ?>"
                                           required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload File -->
                    <div class="form-group">
                        <label for="file_arsip">
                            <i class="fas fa-upload"></i> Upload File Arsip <span class="text-danger">*</span>
                        </label>
                        <div class="custom-file">
                            <input type="file" 
                                   class="custom-file-input" 
                                   id="file_arsip" 
                                   name="file_arsip" 
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   required>
                            <label class="custom-file-label" for="file_arsip">Pilih file...</label>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Format: PDF, JPG, PNG. Maksimal: <strong>2MB</strong>
                        </small>
                    </div>

                    <!-- Preview Area -->
                    <div id="filePreview" class="alert alert-info" style="display: none;">
                        <h5><i class="fas fa-eye"></i> Preview File:</h5>
                        <div id="previewContent"></div>
                    </div>

                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Surat
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset Form
                    </button>
                    <a href="kelola_surat_masuk.php" class="btn btn-default float-right">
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
    <div class="col-md-12">
        <div class="card card-info collapsed-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-lightbulb"></i> Tips Pengisian Form</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <ul>
                    <li><strong>Nomor Surat:</strong> Masukkan sesuai nomor yang tertera di surat asli</li>
                    <li><strong>Pengirim:</strong> Nama lengkap instansi atau perorangan yang mengirim surat</li>
                    <li><strong>Perihal:</strong> Ringkasan singkat mengenai isi surat</li>
                    <li><strong>Kategori:</strong> Pilih kategori yang sesuai untuk memudahkan pencarian</li>
                    <li><strong>Tanggal Surat:</strong> Tanggal yang tertera di surat</li>
                    <li><strong>Tanggal Diterima:</strong> Tanggal saat surat diterima di kantor</li>
                    <li><strong>File Arsip:</strong> Scan atau foto surat dalam format PDF/JPG/PNG (max 2MB)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk Custom File Input & Validasi -->
<script>
    // Update label file input saat file dipilih
    document.getElementById('file_arsip').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const label = e.target.nextElementSibling;
        
        if (file) {
            label.textContent = file.name;
            
            // Validasi ukuran file
            const fileSize = file.size / 1024 / 1024; // dalam MB
            if (fileSize > 2) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Terlalu Besar',
                    text: 'Ukuran file maksimal adalah 2MB',
                    confirmButtonText: 'OK'
                });
                e.target.value = ''; // Reset input
                label.textContent = 'Pilih file...';
                document.getElementById('filePreview').style.display = 'none';
                return;
            }
            
            // Preview untuk gambar
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewContent').innerHTML = 
                        '<img src="' + e.target.result + '" class="img-fluid" style="max-height: 300px;">';
                    document.getElementById('filePreview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else if (file.type === 'application/pdf') {
                document.getElementById('previewContent').innerHTML = 
                    '<i class="far fa-file-pdf fa-5x text-danger"></i><br><strong>' + file.name + '</strong>';
                document.getElementById('filePreview').style.display = 'block';
            }
        } else {
            label.textContent = 'Pilih file...';
            document.getElementById('filePreview').style.display = 'none';
        }
    });

    // Validasi form sebelum submit
    document.getElementById('formTambahSurat').addEventListener('submit', function(e) {
        const fileInput = document.getElementById('file_arsip');
        
        if (fileInput.files.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'File Belum Dipilih',
                text: 'Silakan pilih file arsip terlebih dahulu',
                confirmButtonText: 'OK'
            });
            return false;
        }
        
        const fileSize = fileInput.files[0].size / 1024 / 1024;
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
    });

    // Reset form handler
    document.querySelector('button[type="reset"]').addEventListener('click', function() {
        document.getElementById('filePreview').style.display = 'none';
        document.querySelector('.custom-file-label').textContent = 'Pilih file...';
    });
</script>

<?php
// Panggil Footer Template
include 'layout_footer.php';
?>
