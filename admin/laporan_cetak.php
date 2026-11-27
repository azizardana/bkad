<?php
// 1. Mulai Session dan Cek Keamanan
session_start();
if (
    !isset($_SESSION['sudah_login']) ||
    $_SESSION['sudah_login'] !== true ||
    $_SESSION['role'] !== 'admin'
) {
    echo "Anda harus login terlebih dahulu.";
    exit;
}

// 2. Hubungkan ke Database
include '../koneksi.php';

// 3. Ambil data filter dari URL (GET)
$tipe_surat = $_GET['tipe_surat'];
$id_kategori = $_GET['id_kategori'];
$tanggal_mulai = $_GET['tanggal_mulai'];
$tanggal_selesai = $_GET['tanggal_selesai'];

// 4. Validasi
if (empty($tipe_surat) || empty($tanggal_mulai) || empty($tanggal_selesai)) {
    echo "Filter tidak lengkap. Harap kembali dan isi semua form.";
    exit;
}

// 5. Ambil data Kategori (jika dipilih)
$nama_kategori = "Semua Kategori";
if (!empty($id_kategori)) {
    $q_kategori = "SELECT nama_kategori FROM kategori WHERE id_kategori = " . (int)$id_kategori;
    $r_kategori = mysqli_query($koneksi, $q_kategori);
    if ($r_kategori && mysqli_num_rows($r_kategori) > 0) {
        $nama_kategori = mysqli_fetch_assoc($r_kategori)['nama_kategori'];
    }
}

// 6. Siapkan dan Eksekusi Query Laporan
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

// Hitung total data
$total_data = mysqli_num_rows($hasil_laporan);

// Tanggal cetak
$tanggal_cetak = date('d F Y');
$bulan_indo = array(
    'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
    'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
    'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
    'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
);
$tanggal_cetak = str_replace(array_keys($bulan_indo), array_values($bulan_indo), $tanggal_cetak);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Arsip Surat - BKAD Kabupaten Asahan</title>
    <style>
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.6;
            padding: 20px;
            color: #000;
            background: #fff;
        }

        /* Kop Surat Premium */
        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 4px double #000;
            padding-bottom: 15px;
            margin-bottom: 25px;
            position: relative;
        }

        .logo-container {
            width: 80px;
            height: 80px;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .logo-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
            border: 3px solid #1e3c72;
        }

        .kop-content {
            flex: 1;
            text-align: center;
        }

        .kop-content h1 {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kop-content h2 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #1e3c72;
        }

        .kop-content p {
            font-size: 12px;
            margin: 2px 0;
        }

        .kop-content .alamat {
            font-style: italic;
        }

        /* Judul Laporan */
        .judul-laporan {
            text-align: center;
            margin: 25px 0;
        }

        .judul-laporan h3 {
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .judul-laporan .subjudul {
            font-size: 14px;
            color: #555;
            margin-top: 5px;
        }

        /* Info Box */
        .info-box {
            background: #f8f9fa;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-label {
            font-weight: bold;
            width: 150px;
            flex-shrink: 0;
        }

        .info-value {
            flex: 1;
        }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-primary {
            background: #007bff;
            color: white;
        }

        .badge-success {
            background: #28a745;
            color: white;
        }

        .badge-info {
            background: #17a2b8;
            color: white;
        }

        /* Tabel Premium */
        .table-wrapper {
            margin-bottom: 30px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            background: white;
        }

        thead {
            background: linear-gradient(to bottom, #2c3e50 0%, #34495e 100%);
            color: white;
        }

        th {
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            border: 1px solid #1e2a38;
        }

        tbody tr {
            border-bottom: 1px solid #dee2e6;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #e9ecef;
        }

        td {
            padding: 10px 8px;
            border: 1px solid #dee2e6;
            vertical-align: top;
        }

        td:first-child {
            text-align: center;
            font-weight: bold;
        }

        .no-data {
            text-align: center;
            padding: 30px;
            color: #999;
            font-style: italic;
        }

        /* Footer & TTD */
        .footer-section {
            margin-top: 40px;
            page-break-inside: avoid;
        }

        .ttd-container {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .ttd-box {
            width: 45%;
            text-align: center;
        }

        .ttd-box.kanan {
            margin-left: auto;
        }

        .ttd-label {
            font-size: 13px;
            margin-bottom: 5px;
        }

        .ttd-tanggal {
            font-size: 12px;
            margin-bottom: 60px;
        }

        .ttd-nama {
            font-size: 13px;
            font-weight: bold;
            border-bottom: 1px solid #000;
            display: inline-block;
            padding-bottom: 2px;
            margin-bottom: 5px;
        }

        .ttd-jabatan {
            font-size: 12px;
        }

        /* Watermark */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            color: rgba(0, 0, 0, 0.03);
            font-weight: bold;
            z-index: -1;
            pointer-events: none;
        }

        /* Print Styles */
        @media print {
            body {
                padding: 15px;
            }

            .info-box {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            thead {
                background: #2c3e50 !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            tbody tr:nth-child(even) {
                background-color: #f8f9fa !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .badge {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .footer-section {
                page-break-inside: avoid;
            }
        }

        /* Responsive untuk preview */
        @media screen and (max-width: 768px) {
            .kop-surat {
                flex-direction: column;
                text-align: center;
            }

            .logo-container {
                margin: 0 auto 15px;
            }

            .ttd-container {
                flex-direction: column;
            }

            .ttd-box {
                width: 100%;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body onload="window.print();">
    
    <!-- Watermark -->
    <div class="watermark">BKAD</div>

    <!-- Kop Surat -->
    <div class="kop-surat">
        <div class="logo-container">
            <div class="logo-placeholder">BA</div>
        </div>
        <div class="kop-content">
            <h1>PEMERINTAH KABUPATEN ASAHAN</h1>
            <h2>BADAN KEUANGAN DAN ASET DAERAH</h2>
            <p class="alamat">Jl. Jenderal Ahmad Yani No. 1, Kisaran, Sumatera Utara 21224</p>
            <p>Telp: (0623) 41010 | Fax: (0623) 41011 | Email: bkad@asahankab.go.id</p>
            <p>Website: www.asahankab.go.id</p>
        </div>
    </div>

    <!-- Judul Laporan -->
    <div class="judul-laporan">
        <h3>Laporan Arsip Surat</h3>
        <p class="subjudul"><?php echo ($tipe_surat == 'masuk') ? 'Surat Masuk' : 'Surat Keluar'; ?></p>
    </div>

    <!-- Info Box -->
    <div class="info-box">
        <div class="info-row">
            <span class="info-label">Tipe Surat</span>
            <span class="info-value">
                <?php 
                if ($tipe_surat == 'masuk') {
                    echo '<span class="badge badge-primary">Surat Masuk</span>';
                } else {
                    echo '<span class="badge badge-success">Surat Keluar</span>';
                }
                ?>
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Kategori</span>
            <span class="info-value">
                <span class="badge badge-info"><?php echo htmlspecialchars($nama_kategori); ?></span>
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Periode Laporan</span>
            <span class="info-value">
                <?php 
                echo date('d/m/Y', strtotime($tanggal_mulai)) . " s/d " . date('d/m/Y', strtotime($tanggal_selesai)); 
                ?>
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Total Data</span>
            <span class="info-value"><strong><?php echo $total_data; ?> Surat</strong></span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal Cetak</span>
            <span class="info-value"><?php echo $tanggal_cetak; ?></span>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th style="width: 100px;">Tanggal</th>
                    <th style="width: 140px;">Nomor Surat</th>
                    <th>Perihal</th>
                    <th style="width: 180px;"><?php echo ($tipe_surat == 'masuk') ? 'Pengirim' : 'Tujuan'; ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if ($total_data == 0) {
                ?>
                    <tr>
                        <td colspan="5" class="no-data">
                            Tidak ada data ditemukan untuk periode ini.
                        </td>
                    </tr>
                <?php
                } else {
                    while ($row = mysqli_fetch_assoc($hasil_laporan)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_surat'])); ?></td>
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

    <!-- Footer & Tanda Tangan -->
    <div class="footer-section">
        <div class="ttd-container">
            <div class="ttd-box"></div>
            <div class="ttd-box kanan">
                <p class="ttd-label">Kisaran, <?php echo $tanggal_cetak; ?></p>
                <p class="ttd-label">Kepala Badan,</p>
                <div style="height: 60px;"></div>
                <p class="ttd-nama">_____________________</p>
                <p class="ttd-jabatan">NIP. ___________________</p>
            </div>
        </div>
    </div>

</body>
</html>