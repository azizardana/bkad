<?php
// 1. Panggil Header Template
include 'layout_header.php';

// 2. Set nilai default
$tipe_surat = "";
$id_kategori = "";
$tanggal_mulai = "";
$tanggal_selesai = "";
$hasil_laporan = null; 

// 3. Ambil data Kategori untuk dropdown
$query_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$hasil_kategori = mysqli_query($koneksi, $query_kategori);

// 4. Cek apakah ada filter yang dikirim
if (isset($_GET['filter'])) {
    
    $tipe_surat = $_GET['tipe_surat'];
    $id_kategori = $_GET['id_kategori'];
    $tanggal_mulai = $_GET['tanggal_mulai'];
    $tanggal_selesai = $_GET['tanggal_selesai'];

    if (empty($tipe_surat) || empty($tanggal_mulai) || empty($tanggal_selesai)) {
        $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Tipe surat dan rentang tanggal wajib diisi.'];
    } else {
        $query_dasar = "";
        if ($tipe_surat == 'masuk') {
            $query_dasar = "SELECT nomor_surat, perihal, pengirim AS pihak_terkait, tanggal_surat FROM surat_masuk";
        } else {
            $query_dasar = "SELECT nomor_surat, perihal, tujuan_surat AS pihak_terkait, tanggal_surat FROM surat_keluar";
        }
        $where_clauses = [];
        $where_clauses[] = "tanggal_surat BETWEEN '$tanggal_mulai' AND '$tanggal_selesai'";
        if (!empty($id_kategori)) {
            $where_clauses[] = "id_kategori = " . (int)$id_kategori;
        }
        $query_final = $query_dasar . " WHERE " . implode(" AND ", $where_clauses) . " ORDER BY tanggal_surat ASC";
        $hasil_laporan = mysqli_query($koneksi, $query_final);
        if (!$hasil_laporan) {
            die("Query Laporan GAGAL: " . mysqli_error($koneksi));
        }
    }
}
?>

<!-- Set judul halaman -->
<script>
    document.getElementById('page-title').innerHTML = '<i class="fas fa-chart-bar"></i> Laporan Arsip Surat';
    document.getElementById('breadcrumb-current').innerHTML = 'Laporan';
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

<!-- Card Filter Laporan -->
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-filter"></i> Filter Laporan</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <form action="laporan.php" method="GET">
            <div class="row">
                <!-- Tipe Surat -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="tipe_surat">
                            Tipe Surat <span class="text-danger">*</span>
                        </label>
                        <select id="tipe_surat" name="tipe_surat" class="form-control" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="masuk" <?php echo ($tipe_surat == 'masuk') ? 'selected' : ''; ?>>
                                <i class="fas fa-inbox"></i> Surat Masuk
                            </option>
                            <option value="keluar" <?php echo ($tipe_surat == 'keluar') ? 'selected' : ''; ?>>
                                <i class="fas fa-paper-plane"></i> Surat Keluar
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Kategori -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="id_kategori">Kategori</label>
                        <select id="id_kategori" name="id_kategori" class="form-control">
                            <option value="">-- Semua Kategori --</option>
                            <?php
                            mysqli_data_seek($hasil_kategori, 0); 
                            while ($row_kategori = mysqli_fetch_assoc($hasil_kategori)) {
                                $selected = ($id_kategori == $row_kategori['id_kategori']) ? 'selected' : '';
                                echo '<option value="' . $row_kategori['id_kategori'] . '" ' . $selected . '>';
                                echo htmlspecialchars($row_kategori['nama_kategori']);
                                echo '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- Dari Tanggal -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="tanggal_mulai">
                            Dari Tanggal <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                            </div>
                            <input type="date" 
                                   id="tanggal_mulai" 
                                   name="tanggal_mulai" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($tanggal_mulai); ?>" 
                                   required>
                        </div>
                    </div>
                </div>

                <!-- Sampai Tanggal -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="tanggal_selesai">
                            Sampai Tanggal <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                            </div>
                            <input type="date" 
                                   id="tanggal_selesai" 
                                   name="tanggal_selesai" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($tanggal_selesai); ?>" 
                                   required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <button type="submit" name="filter" value="true" class="btn btn-primary">
                        <i class="fas fa-search"></i> Tampilkan Laporan
                    </button>
                    
                    <?php if ($hasil_laporan !== null && mysqli_num_rows($hasil_laporan) > 0) : ?>
                    <a href="#" id="btn-cetak" class="btn btn-info">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if ($hasil_laporan !== null) : ?>
    <!-- Card Hasil Laporan -->
    <div class="card">
        <div class="card-header bg-primary">
            <h3 class="card-title"><i class="fas fa-file-alt"></i> Hasil Laporan</h3>
            <div class="card-tools">
                <span class="badge badge-light">
                    Total: <?php echo mysqli_num_rows($hasil_laporan); ?> Surat
                </span>
            </div>
        </div>
        <div class="card-body">
            <!-- Info Laporan -->
            <div class="alert alert-info">
                <h5><i class="icon fas fa-info-circle"></i> Informasi Laporan</h5>
                <p class="mb-1">
                    <strong>Tipe Surat:</strong> 
                    <?php 
                    if ($tipe_surat == 'masuk') {
                        echo '<span class="badge badge-primary"><i class="fas fa-inbox"></i> Surat Masuk</span>';
                    } else {
                        echo '<span class="badge badge-success"><i class="fas fa-paper-plane"></i> Surat Keluar</span>';
                    }
                    ?>
                </p>
                <p class="mb-1">
                    <strong>Periode:</strong> 
                    <?php echo date('d/m/Y', strtotime($tanggal_mulai)) . " s/d " . date('d/m/Y', strtotime($tanggal_selesai)); ?>
                </p>
                <?php if (!empty($id_kategori)) : 
                    // Ambil nama kategori
                    mysqli_data_seek($hasil_kategori, 0);
                    $nama_kategori_terpilih = "";
                    while ($row_kat = mysqli_fetch_assoc($hasil_kategori)) {
                        if ($row_kat['id_kategori'] == $id_kategori) {
                            $nama_kategori_terpilih = $row_kat['nama_kategori'];
                            break;
                        }
                    }
                ?>
                <p class="mb-0">
                    <strong>Kategori:</strong> 
                    <span class="badge badge-info"><?php echo htmlspecialchars($nama_kategori_terpilih); ?></span>
                </p>
                <?php endif; ?>
            </div>

            <!-- Tabel Laporan -->
            <div class="table-responsive">
                <table class="table table-hover table-striped text-nowrap">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 50px;">No.</th>
                            <th style="width: 120px;">Tanggal Surat</th>
                            <th>Nomor Surat</th>
                            <th>Perihal</th>
                            <th><?php echo ($tipe_surat == 'masuk') ? 'Pengirim' : 'Tujuan'; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($hasil_laporan) == 0) {
                        ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                    <h5>Tidak Ada Data</h5>
                                    <p class="text-muted">Tidak ada data ditemukan untuk filter ini.</p>
                                </td>
                            </tr>
                        <?php
                        } else {
                            while ($row = mysqli_fetch_assoc($hasil_laporan)) {
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <small>
                                        <i class="far fa-calendar-alt"></i> 
                                        <?php echo date('d/m/Y', strtotime($row['tanggal_surat'])); ?>
                                    </small>
                                </td>
                                <td><strong><?php echo htmlspecialchars($row['nomor_surat']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['perihal']); ?></td>
                                <td><?php echo htmlspecialchars($row['pihak_terkait']); ?></td>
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

    <!-- Script untuk Cetak -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnCetak = document.getElementById('btn-cetak');
            if (btnCetak) {
                btnCetak.addEventListener('click', function(e) {
                    e.preventDefault(); 
                    var tipe = document.getElementById('tipe_surat').value;
                    var kategori = document.getElementById('id_kategori').value;
                    var mulai = document.getElementById('tanggal_mulai').value;
                    var selesai = document.getElementById('tanggal_selesai').value;
                    var urlCetak = `laporan_cetak.php?tipe_surat=${tipe}&id_kategori=${kategori}&tanggal_mulai=${mulai}&tanggal_selesai=${selesai}`;
                    window.open(urlCetak, '_blank');
                });
            }
        });
    </script>
    
<?php endif; ?>

<!-- Info Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card card-info collapsed-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-lightbulb"></i> Panduan Penggunaan</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <ul>
                    <li><strong>Tipe Surat:</strong> Pilih apakah ingin melihat laporan Surat Masuk atau Surat Keluar</li>
                    <li><strong>Kategori:</strong> Opsional, untuk memfilter berdasarkan kategori tertentu</li>
                    <li><strong>Periode:</strong> Tentukan rentang tanggal untuk laporan yang ingin ditampilkan</li>
                    <li><strong>Cetak:</strong> Tombol cetak akan muncul setelah laporan ditampilkan</li>
                    <li><strong>Format Cetak:</strong> Laporan akan dibuka di tab baru dalam format yang siap dicetak</li>
                </ul>
            </div>
        </div>
    </div>
</div>
        
<?php
// Panggil Footer Template
include 'layout_footer.php';
?>