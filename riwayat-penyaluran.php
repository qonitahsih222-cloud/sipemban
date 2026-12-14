        <!-- Banner Utama -->
        <div class="card card-custom bg-white p-4 mb-4 border-start border-success border-5">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h3 class="fw-bold text-success mb-1">Penyaluran Bantuan</h3>
                    <p class="text-muted mb-0">Berikut detail penyaluran</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <button type="button" onclick="history.back()" class="btn btn-success btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalPengajuan">
                        <i class="fa fa-home me-1"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
		
		
<?php
// riwayat-penyaluran.php
// Di-include dari dashboard.php?page=riwayat-penyaluran

if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$idUser = (int) $_SESSION['id_user'];

// Buat tabel bukti jika belum ada
mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS tbl_bukti_penyaluran (
    id_bukti INT AUTO_INCREMENT PRIMARY KEY,
    id_pengajuan INT NOT NULL,
    id_user INT NOT NULL,
    jenis_bukti VARCHAR(20) NOT NULL,
    nama_file VARCHAR(255) NOT NULL,
    keterangan VARCHAR(255) NULL,
    tanggal_upload DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Deteksi kolom tanggal penyaluran (jika belum ada, pakai status disetujui)
$kolomAda = array();
$kr = mysqli_query($koneksi, "SHOW COLUMNS FROM tbl_pengajuan");
while ($k = mysqli_fetch_assoc($kr)) {
    $kolomAda[] = $k['Field'];
}

// Tentukan nama kolom ID
if (in_array('id_pengajuan', $kolomAda)) {
    $idCol = 'id_pengajuan';
} else {
    $idCol = 'id';
}

// Query pengajuan yang sudah disalurkan / disetujui
if (in_array('tanggal_penyaluran', $kolomAda)) {
    $query = "SELECT * FROM tbl_pengajuan 
              WHERE id_user = '$idUser' AND tanggal_penyaluran IS NOT NULL 
              ORDER BY $idCol DESC";
} else {
    $query = "SELECT * FROM tbl_pengajuan 
              WHERE id_user = '$idUser' 
              AND LOWER(TRIM(status)) IN ('disetujui','approved','diterima','lolos','disalurkan') 
              ORDER BY $idCol DESC";
}
$result = mysqli_query($koneksi, $query);

// Kumpulkan bukti per pengajuan
$buktiSemua = array();
$rb = mysqli_query($koneksi, "SELECT * FROM tbl_bukti_penyaluran WHERE id_user = '$idUser' ORDER BY tanggal_upload DESC");
while ($b = mysqli_fetch_assoc($rb)) {
    if (!isset($buktiSemua[$b['id_pengajuan']])) {
        $buktiSemua[$b['id_pengajuan']] = array();
    }
    $buktiSemua[$b['id_pengajuan']][] = $b;
}

// ===== PROSES UPLOAD BUKTI =====
$pesan = '';
$pesanTipe = 'danger';

if (isset($_POST['aksi']) && $_POST['aksi'] == 'upload_bukti') {

    $idPengajuan = (int) $_POST['id_pengajuan'];
    $jenis       = $_POST['jenis_bukti'];
    $keterangan  = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';

    // Aturan format per jenis
    $extIzin = array(
        'foto'    => array('jpg', 'jpeg', 'png', 'webp'),
        'video'   => array('mp4', 'webm', 'mov'),
        'dokumen' => array('pdf')
    );
    $maxMB = array('foto' => 5, 'video' => 50, 'dokumen' => 5);

    // Pastikan pengajuan milik user ini
    $cek = mysqli_query($koneksi, "SELECT $idCol FROM tbl_pengajuan 
                                   WHERE $idCol = '$idPengajuan' AND id_user = '$idUser'");

    if (mysqli_num_rows($cek) == 0) {
        $pesan = 'Pengajuan tidak ditemukan atau bukan milik Anda.';
    } elseif (!isset($extIzin[$jenis])) {
        $pesan = 'Jenis bukti tidak valid.';
    } elseif (!isset($_FILES['file_bukti']) || $_FILES['file_bukti']['error'] != 0) {
        $pesan = 'File gagal diunggah. Untuk video besar, perbesar upload_max_filesize di php.ini.';
    } else {
        $namaAsli = $_FILES['file_bukti']['name'];
        $ukuran   = $_FILES['file_bukti']['size'];
        $tmp      = $_FILES['file_bukti']['tmp_name'];
        $ext      = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));

        if (!in_array($ext, $extIzin[$jenis])) {
            $pesan = 'Format tidak didukung untuk ' . $jenis . '. Gunakan: ' . implode(', ', $extIzin[$jenis]) . '.';
        } elseif ($ukuran > $maxMB[$jenis] * 1024 * 1024) {
            $pesan = 'Ukuran file maksimal ' . $maxMB[$jenis] . ' MB.';
        } else {
            $folder = dirname(__FILE__) . '/uploads/bukti_penyaluran/';
            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            // Nama file acak agar aman
            $namaBaru = 'bukti_' . $idPengajuan . '_' . md5(uniqid(rand(), true)) . '.' . $ext;

            if (move_uploaded_file($tmp, $folder . $namaBaru)) {
                $jenisAman  = mysqli_real_escape_string($koneksi, $jenis);
                $ketAman    = mysqli_real_escape_string($koneksi, $keterangan);
                $namaAman   = mysqli_real_escape_string($koneksi, $namaBaru);

                mysqli_query($koneksi, "INSERT INTO tbl_bukti_penyaluran 
                    (id_pengajuan, id_user, jenis_bukti, nama_file, keterangan) 
                    VALUES ('$idPengajuan', '$idUser', '$jenisAman', '$namaAman', '$ketAman')");

                header('Location: dashboard.php?page=riwayat-penyaluran&status=sukses');
                exit;
            } else {
                $pesan = 'Gagal menyimpan file ke folder uploads/bukti_penyaluran. Cek izin folder.';
            }
        }
    }
}

if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
    $pesan = 'Bukti penyaluran berhasil diunggah. Terima kasih!';
    $pesanTipe = 'success';
}
?>

<style>
    .rpv-hero {
        background: linear-gradient(135deg, #0f766e, #134e4a);
        border-radius: 16px; padding: 26px; color: #fff;
        box-shadow: 0 8px 20px rgba(15,118,110,.25);
    }
    .rpv-hero h3 { font-weight: 800; margin: 0 0 4px; }
    .rpv-hero p { color: #99f6e4; margin: 0; }

    .rpv-strip {
        background: #fff; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,.06);
        display: flex; flex-wrap: wrap; margin-bottom: 22px;
    }
    .rpv-strip .item { flex: 1; min-width: 150px; padding: 16px; text-align: center; }
    .rpv-strip .item + .item { border-left: 1px solid #f1f5f9; }
    .rpv-strip .angka { font-size: 1.3rem; font-weight: 800; color: #0f766e; }
    .rpv-strip .label { font-size: .75rem; color: #64748b; text-transform: uppercase; }

    .rpv-entry {
        background: #fff; border-radius: 14px; padding: 20px;
        box-shadow: 0 3px 10px rgba(0,0,0,.05); margin-bottom: 16px;
        border-left: 5px solid #0f766e;
    }
    .rpv-entry h6 { color: #0f766e; font-weight: 700; }
    .rpv-nominal { font-size: 1.1rem; font-weight: 800; color: #b45309; }

    .rpv-bukti { width: 84px; height: 84px; border-radius: 10px; object-fit: cover;
                 border: 2px solid #99f6e4; }
    .rpv-filebox { width: 84px; height: 84px; border-radius: 10px; background: #f0fdfa;
                   border: 2px solid #99f6e4; color: #0f766e; font-size: 1.5rem;
                   display: flex; align-items: center; justify-content: center; }
    .rpv-ket { font-size: .68rem; color: #64748b; max-width: 84px;
               overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    .rpv-btn { background: #0f766e; color: #fff; border: none; border-radius: 999px;
               padding: 7px 18px; font-weight: 600; }
    .rpv-btn:hover { background: #115e59; color: #fff; }
    .rpv-modal-head { background: #0f766e; color: #fff; }

    .rpv-kosong { background: #f0fdfa; border: 2px dashed #5eead4; border-radius: 16px;
                  padding: 45px 20px; text-align: center; }
    .rpv-kosong i { font-size: 2.4rem; color: #0f766e; }
</style>

<!-- Header -->
<div class="rpv-hero mb-4">
    <h3><i class="fa-solid fa-hand-holding-dollar me-2"></i>Riwayat Penyaluran Bantuan</h3>
    <p>Daftar bantuan yang sudah Anda terima. Unggah foto, video, atau dokumen sebagai bukti penerimaan.</p>
</div>

<?php if ($pesan != '') { ?>
    <div class="alert alert-<?= $pesanTipe ?> alert-dismissible fade show">
        <?= htmlspecialchars($pesan) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php } ?>

<?php
// Hitung ringkasan
$totalData = mysqli_num_rows($result);
$totalNominal = 0;
$totalBukti = 0;
while ($r = mysqli_fetch_assoc($result)) {
    if (isset($r['nominal_disalurkan']) && $r['nominal_disalurkan'] != null && $r['nominal_disalurkan'] != '') {
        $totalNominal += (float)$r['nominal_disalurkan'];
    } elseif (isset($r['nominal_permohonan'])) {
        $totalNominal += (float)$r['nominal_permohonan'];
    }
    if (isset($buktiSemua[$r[$idCol]])) {
        $totalBukti += count($buktiSemua[$r[$idCol]]);
    }
}
mysqli_data_seek($result, 0); // kembalikan pointer ke awal
?>

<!-- Strip statistik -->
<div class="rpv-strip">
    <div class="item">
        <div class="angka"><?= $totalData ?></div>
        <div class="label">Penyaluran</div>
    </div>
    <div class="item">
        <div class="angka">Rp <?= number_format($totalNominal, 0, ',', '.') ?></div>
        <div class="label">Total Diterima</div>
    </div>
    <div class="item">
        <div class="angka"><?= $totalBukti ?></div>
        <div class="label">Bukti Diunggah</div>
    </div>
</div>

<?php if ($totalData == 0) { ?>
    <div class="rpv-kosong">
        <i class="fa-solid fa-box-open mb-3"></i>
        <h5 class="fw-bold" style="color:#0f766e">Belum Ada Riwayat Penyaluran</h5>
        <p class="text-muted mb-0">Riwayat akan muncul setelah bantuan Anda disalurkan oleh BAZNAS.</p>
    </div>
<?php } else { ?>

    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) {
        $idP = $row[$idCol];

        // Tentukan tanggal tampil
        if (isset($row['tanggal_penyaluran']) && $row['tanggal_penyaluran'] != null) {
            $tglTampil = date('d M Y', strtotime($row['tanggal_penyaluran']));
        } elseif (isset($row['tanggal_pengajuan']) && $row['tanggal_pengajuan'] != null) {
            $tglTampil = date('d M Y', strtotime($row['tanggal_pengajuan']));
        } elseif (isset($row['tanggal']) && $row['tanggal'] != null) {
            $tglTampil = date('d M Y', strtotime($row['tanggal']));
        } else {
            $tglTampil = '-';
        }

        // Tentukan nominal tampil
        if (isset($row['nominal_disalurkan']) && $row['nominal_disalurkan'] != null && $row['nominal_disalurkan'] != '') {
            $nominalTampil = (float)$row['nominal_disalurkan'];
        } elseif (isset($row['nominal_permohonan'])) {
            $nominalTampil = (float)$row['nominal_permohonan'];
        } else {
            $nominalTampil = 0;
        }

        // Bukti milik pengajuan ini
        $daftarBukti = array();
        if (isset($buktiSemua[$idP])) {
            $daftarBukti = $buktiSemua[$idP];
        }
        $sudahAdaBukti = (count($daftarBukti) > 0);
    ?>
    <div class="rpv-entry">
        <div class="d-flex justify-content-between flex-wrap mb-2">
            <div>
                <h6 class="mb-1">
                    <i class="fa-solid fa-file-circle-check me-1"></i>
                    <?= isset($row['kategori_bantuan']) ? htmlspecialchars($row['kategori_bantuan']) : 'Bantuan' ?>
                </h6>
                <small class="text-muted">
                    <i class="fa-solid fa-calendar-day me-1"></i><?= $tglTampil ?>
                    <?php if (isset($row['metode_penyaluran']) && $row['metode_penyaluran'] != null && $row['metode_penyaluran'] != '') { ?>
                        &nbsp;&bull;&nbsp;<i class="fa-solid fa-truck-fast me-1"></i><?= htmlspecialchars($row['metode_penyaluran']) ?>
                    <?php } ?>
                </small>
            </div>
            <div class="text-end">
                <div class="rpv-nominal">Rp <?= number_format($nominalTampil, 0, ',', '.') ?></div>
                <?php if ($sudahAdaBukti) { ?>
                    <span class="badge" style="background:#ccfbf1; color:#0f766e;">
                        <i class="fa-solid fa-circle-check me-1"></i>Bukti Tersedia
                    </span>
                <?php } else { ?>
                    <span class="badge" style="background:#fef3c7; color:#b45309;">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i>Perlu Bukti
                    </span>
                <?php } ?>
            </div>
        </div>

        <!-- Galeri bukti -->
        <?php if ($sudahAdaBukti) { ?>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php foreach ($daftarBukti as $b) {
                    $urlFile = 'uploads/bukti_penyaluran/' . rawurlencode($b['nama_file']);

                    // Tentukan ikon
                    if ($b['jenis_bukti'] == 'video') {
                        $ikon = 'fa-video';
                    } elseif ($b['jenis_bukti'] == 'dokumen') {
                        $ikon = 'fa-file-pdf';
                    } else {
                        $ikon = 'fa-image';
                    }

                    if ($b['keterangan'] != null && $b['keterangan'] != '') {
                        $labelB = $b['keterangan'];
                    } else {
                        $labelB = $b['jenis_bukti'];
                    }
                ?>
                    <div class="text-center">
                        <?php if ($b['jenis_bukti'] == 'foto') { ?>
                            <a href="<?= $urlFile ?>" target="_blank">
                                <img src="<?= $urlFile ?>" class="rpv-bukti" alt="Bukti">
                            </a>
                        <?php } else { ?>
                            <a href="<?= $urlFile ?>" target="_blank" class="text-decoration-none">
                                <div class="rpv-filebox"><i class="fa-solid <?= $ikon ?>"></i></div>
                            </a>
                        <?php } ?>
                        <div class="rpv-ket"><?= htmlspecialchars($labelB) ?></div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>

        <!-- Tombol buka modal upload -->
        <button type="button" class="btn rpv-btn btn-sm"
                data-bs-toggle="modal" data-bs-target="#modalBukti<?= $idP ?>">
            <i class="fa-solid fa-cloud-arrow-up me-1"></i>
            <?= $sudahAdaBukti ? 'Tambah Bukti' : 'Unggah Bukti Penyaluran' ?>
        </button>
    </div>

    <!-- Modal upload -->
    <div class="modal fade" id="modalBukti<?= $idP ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="aksi" value="upload_bukti">
                    <input type="hidden" name="id_pengajuan" value="<?= $idP ?>">
                    <div class="modal-header rpv-modal-head">
                        <h5 class="modal-title fw-bold">
                            <i class="fa-solid fa-cloud-arrow-up me-2"></i>Unggah Bukti Penyaluran
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Bukti</label>
                            <select class="form-select" name="jenis_bukti" required>
                                <option value="foto" selected>Foto (JPG/PNG/WebP, maks 5 MB)</option>
                                <option value="video">Video (MP4/WebM/MOV, maks 50 MB)</option>
                                <option value="dokumen">Dokumen (PDF, maks 5 MB)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih File</label>
                            <input type="file" class="form-control" name="file_bukti" required
                                   accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,.mov,.pdf">
                        </div>
                        <div class="mb-1">
                            <label class="form-label fw-semibold">Keterangan (opsional)</label>
                            <input type="text" class="form-control" name="keterangan" maxlength="255"
                                   placeholder="Contoh: Penyerahan bantuan modal usaha">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn rpv-btn">
                            <i class="fa-solid fa-paper-plane me-1"></i> Unggah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php $no++; } // end while ?>
<?php } // end if totalData ?>