<?php
// 1. Panggil Header Template
session_start(); 
include 'layout_header.php';

// 2. Cek apakah ada ID di URL
if (!isset($_GET['id'])) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'ID kategori tidak valid.'];
    header("Location: kelola_kategori.php");
    exit;
}

// 3. Ambil ID dan Ambil Data Kategori dari Database
$id_kategori = (int)$_GET['id'];
$query = "SELECT nama_kategori FROM kategori WHERE id_kategori = $id_kategori";
$hasil = mysqli_query($koneksi, $query);

if (mysqli_num_rows($hasil) == 0) {
    $_SESSION['pesan'] = ['jenis' => 'gagal', 'isi' => 'Data kategori tidak ditemukan.'];
    header("Location: kelola_kategori.php");
    exit;
}

// 4. Ambil data ke variabel
$data_kategori = mysqli_fetch_assoc($hasil);
?>

<script>
    document.getElementById('page-title').innerHTML = 'Edit Kategori';
</script>

<div class="form-container" style="margin: 0 auto;">
    <h2>Formulir Edit Kategori</h2>
        
    <?php
    // Tampilkan "Flash Message" jika ada
    if (isset($_SESSION['pesan'])) {
        $jenis_alert = $_SESSION['pesan']['jenis'] == 'sukses' ? 'alert-sukses' : 'alert-gagal';
        echo '<div class="' . $jenis_alert . '">' . htmlspecialchars($_SESSION['pesan']['isi']) . '</div>';
        unset($_SESSION['pesan']);
    }
    ?>

    <form action="edit_kategori_proses.php" method="POST">

        <input type="hidden" name="id_kategori" value="<?php echo $id_kategori; ?>">

        <div class="form-group">
            <label for="nama_kategori">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" 
                   value="<?php echo htmlspecialchars($data_kategori['nama_kategori']); ?>" required>
        </div>
        
        <button type="submit" class="btn-submit" style="background-color: #007bff;">Update Kategori</button>
    </form>
    
    <a href="kelola_kategori.php" class="btn-kembali">&laquo; Kembali ke Kelola Kategori</a>
</div>
        
<?php
// 7. Panggil Footer Template
include 'layout_footer.php';
?>