<?php
// Di-include dari dashboard.php?page=Survei-Disetujui

$idUserSurvei = (int) ($_SESSION['id_user'] ?? 0);

// Bersihkan sisa result set jika ada query/stored procedure sebelumnya di koneksi yang sama
if (isset($koneksi) && $koneksi instanceof mysqli) {
    while (mysqli_more_results($koneksi) && mysqli_next_result($koneksi)) {
        $extraRes = mysqli_use_result($koneksi);
        if ($extraRes instanceof mysqli_result) {
            mysqli_free_result($extraRes);
        }
    }
}

$sqlSurvei = "SELECT *
              FROM tbl_pengajuan
              WHERE LOWER(TRIM(status)) IN ('disetujui','approved','diterima','lolos')
              ORDER BY id_pengajuan DESC";

$res = mysqli_query($koneksi, $sqlSurvei);
if (!$res) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$data = [];
$totalNominal = 0;
while ($r = mysqli_fetch_assoc($res)) {
    $data[] = $r;
    $totalNominal += (float)($r['nominal_permohonan'] ?? 0);
}
$totalData = count($data);
?>

<style>
    .sd-head { background:#fff; border-left:5px solid #006837; border-radius:12px; padding:20px 24px; box-shadow:0 4px 8px rgba(0,0,0,.05); }
    .sd-head h3 { color:#006837; font-weight:700; margin:0; }

    .sd-card { border:none; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,.05); height:100%; }
    .sd-icon { width:48px; height:48px; border-radius:12px; background:#dcfce7; color:#006837;
               display:flex; align-items:center; justify-content:center; font-size:1.25rem; }

    .sd-table thead th { background:#006837; color:#fff; font-weight:600; border:none; white-space:nowrap; }
    .sd-table thead th:first-child { border-top-left-radius:10px; }
    .sd-table thead th:last-child  { border-top-right-radius:10px; }
    .sd-table tbody tr:hover { background:#f1faf5; }
    .sd-table td { vertical-align:middle; }

    .sd-pill { display:inline-flex; align-items:center; gap:6px; padding:5px 12px; border-radius:999px;
               font-size:.8rem; font-weight:600; white-space:nowrap; background:#d8f3e3; color:#006837; }

    .sd-empty { background:#f0fdf4; border:1px dashed #86efac; border-radius:12px; padding:45px 20px; text-align:center; }
    .sd-empty i { font-size:2.5rem; color:#006837; }
</style>

<!-- Header -->
<div class="sd-head mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h3><i class="fa-solid fa-user-check me-2"></i>Survei Disetujui</h3>
            <p class="text-muted mb-0">
                Pengajuan yang sudah disetujui Kantor BAZNAS siap disalurkan.
            </p>
        </div>
        <span class="sd-pill"><i class="fa-solid fa-circle-check"></i> Siap Disalurkan</span>
		<button type="button" onclick="history.back()" class="btn btn-success btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalPengajuan"><i class="fa fa-home me-1"></i> Kembali
    </div>
</div>

<!-- Kartu ringkasan ke samping -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card sd-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="sd-icon"><i class="fa-solid fa-file-circle-check"></i></div>
                <div>
                    <small class="text-muted d-block">Pengajuan Disetujui</small>
                    <h5 class="fw-bold text-success mb-0"><?= $totalData ?> Pengajuan</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card sd-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="sd-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                <div>
                    <small class="text-muted d-block">Total Nominal</small>
                    <h5 class="fw-bold text-success mb-0">Rp <?= number_format($totalNominal, 0, ',', '.') ?></h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card sd-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="sd-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                <div>
                    <small class="text-muted d-block">Status Penyaluran</small>
                    <h5 class="fw-bold text-success mb-0">Siap Disalurkan</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel -->
<?php if ($totalData === 0): ?>
    <div class="sd-empty">
        <i class="fa-solid fa-circle-check mb-3"></i>
        <h5 class="fw-bold text-success">Belum Ada Pengajuan Disetujui</h5>
        <p class="text-muted mb-0">Belum ada ajuan Anda yang disetujui Kantor BAZNAS dan siap disalurkan.</p>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="table-responsive">
            <table class="table sd-table mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Program Bantuan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; foreach ($data as $row):
                    $tgl = $row['tanggal_pengajuan'] ?? ($row['tanggal'] ?? ($row['created_at'] ?? ''));
                    $catatan = $row['catatan_survei'] ?? ($row['catatan_verifikator'] ?? ($row['keterangan'] ?? ''));
                    if ($catatan === '' || $catatan === null) {
                        $catatan = 'Disetujui Kantor BAZNAS, siap disalurkan.';
                    }
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $tgl ? date('d M Y', strtotime($tgl)) : '-' ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['kategori_bantuan'] ?? '-') ?></td>
                        <td>Rp <?= number_format((float)($row['nominal_permohonan'] ?? 0), 0, ',', '.') ?></td>
                        <td>
                            <span class="sd-pill">
                                <i class="fa-solid fa-circle-check"></i> Disetujui &amp; Siap Disalurkan
                            </span>
                        </td>
                        <td class="text-muted small"><?= htmlspecialchars($catatan) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>