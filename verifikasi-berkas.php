<!-- Banner Utama -->
<div class="card card-custom bg-white p-4 mb-4 border-start border-success border-5">
    <div class="d-flex align-items-center justify-content-between flex-wrap">
        <div>
            <h3 class="fw-bold text-success mb-1">Verifikasi Berkas</h3>
            <p class="text-muted mb-0">Berikut detail verifikasi berkas</p>
        </div>
        <div class="mt-3 mt-md-0">
            <button type="button" onclick="history.back()" class="btn btn-success btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalPengajuan">
                <i class="fa fa-home me-1"></i> Kembali
            </button>
        </div>
    </div>
</div>

<?php
// Di-include dari dashboard.php?page=Verifikasi-Berkas
$idUserVerif = (int) ($_SESSION['id_user'] ?? 0);
$pesanVerif = '';

// Proses update status saat tombol Ditolak / Disetujui diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_verifikasi'])) {
    $idPengajuan = (int) ($_POST['id_pengajuan'] ?? 0);
    $statusInput = strtolower(trim((string) ($_POST['status_baru'] ?? '')));

    $statusDiizinkan = [
        'disetujui' => 'Disetujui',
        'ditolak'   => 'Ditolak',
    ];

    if ($idPengajuan > 0 && isset($statusDiizinkan[$statusInput])) {
        $statusSimpan = $statusDiizinkan[$statusInput];
        $stmtUpd = mysqli_prepare($koneksi, "UPDATE tbl_pengajuan SET status = ? WHERE id_pengajuan = ?");
        if ($stmtUpd) {
            mysqli_stmt_bind_param($stmtUpd, "si", $statusSimpan, $idPengajuan);
            if (mysqli_stmt_execute($stmtUpd)) {
                $pesanVerif = "Status pengajuan #{$idPengajuan} berhasil diubah menjadi {$statusSimpan}.";
            } else {
                $pesanVerif = "Gagal memperbarui status: " . mysqli_error($koneksi);
            }
            mysqli_stmt_close($stmtUpd);
        }
    }
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM tbl_pengajuan ORDER BY id_pengajuan DESC");
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

// Kelompokkan status dari database ke 3 tampilan
function petaStatus($s) {
    $s = strtolower(trim((string)$s));
    if (in_array($s, ['disetujui', 'approved', 'diterima', 'lolos'])) return 'disetujui';
    if (in_array($s, ['ditolak', 'rejected', 'tidak lolos']))         return 'ditolak';
    return 'diproses'; // termasuk "Verifikasi Berkas"
}

$badge = [
    'diproses'  => ['class' => 'vb-diproses',  'icon' => 'fa-hourglass-half', 'label' => 'Diproses'],
    'disetujui' => ['class' => 'vb-disetujui', 'icon' => 'fa-circle-check',   'label' => 'Disetujui'],
    'ditolak'   => ['class' => 'vb-ditolak',   'icon' => 'fa-circle-xmark',   'label' => 'Ditolak'],
];

$data = [];
$hitung = ['semua' => 0, 'diproses' => 0, 'disetujui' => 0, 'ditolak' => 0];
while ($r = mysqli_fetch_assoc($res)) {
    $r['_grup'] = petaStatus($r['status'] ?? '');
    $hitung['semua']++;
    $hitung[$r['_grup']]++;
    $data[] = $r;
}
?>

<?php if ($pesanVerif !== ''): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($pesanVerif) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<style>
    .vb-head { background:#fff; border-left:5px solid #006837; border-radius:12px; padding:20px 24px; box-shadow:0 4px 8px rgba(0,0,0,.05); }
    .vb-head h3 { color:#006837; font-weight:700; margin:0; }

    .vb-filter .btn { border-radius:999px; font-size:.85rem; border:1px solid #006837; color:#006837; background:#fff; }
    .vb-filter .btn.active, .vb-filter .btn:hover { background:#006837; color:#fff; }
    .vb-filter .badge { background:#e6f4ec; color:#006837; margin-left:4px; }
    .vb-filter .btn.active .badge { background:#fff; }

    .vb-table thead th { background:#006837; color:#fff; font-weight:600; border:none; white-space:nowrap; }
    .vb-table thead th:first-child { border-top-left-radius:10px; }
    .vb-table thead th:last-child  { border-top-right-radius:10px; }
    .vb-table tbody tr:hover { background:#f1faf5; }
    .vb-table td { vertical-align:middle; }

    .vb-pill { display:inline-flex; align-items:center; gap:6px; padding:5px 12px; border-radius:999px; font-size:.8rem; font-weight:600; white-space:nowrap; }
    .vb-diproses  { background:#fff8e1; color:#8a6d00; }
    .vb-disetujui { background:#d8f3e3; color:#006837; }
    .vb-ditolak   { background:#fde2e2; color:#b02a2a; }
</style>

<!-- Filter status -->
<div class="vb-filter d-flex flex-wrap gap-2 mb-3">
    <button type="button" class="btn btn-sm active" data-filter="semua">Semua <span class="badge"><?= $hitung['semua'] ?></span></button>
    <button type="button" class="btn btn-sm" data-filter="diproses">Diproses <span class="badge"><?= $hitung['diproses'] ?></span></button>
    <button type="button" class="btn btn-sm" data-filter="disetujui">Disetujui <span class="badge"><?= $hitung['disetujui'] ?></span></button>
    <button type="button" class="btn btn-sm" data-filter="ditolak">Ditolak <span class="badge"><?= $hitung['ditolak'] ?></span></button>
</div>

<!-- Tabel -->
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="table-responsive">
        <table class="table vb-table mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Program Bantuan</th>
                    <th>Nominal Diajukan</th>
                    <th>Hasil Verifikasi</th>
                    <th>Keterangan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($data)): ?>
                <tr><td colspan="7" class="text-center text-muted py-5">Belum ada pengajuan.</td></tr>
            <?php else: $no = 1; foreach ($data as $row):
                $g = $row['_grup'];
                $b = $badge[$g];
                $tgl = $row['tanggal_pengajuan'] ?? ($row['tanggal'] ?? ($row['created_at'] ?? ''));
                $catatan = $row['catatan_verifikator'] ?? ($row['keterangan'] ?? '');
                $idP = (int) ($row['id_pengajuan'] ?? 0);

                // Keterangan default kalau petugas belum menulis catatan
                if ($catatan === '' || $catatan === null) {
                    $defaultKet = [
                        'diproses'  => 'Berkas sedang diperiksa petugas.',
                        'disetujui' => 'Lanjut ke tahap survei.',
                        'ditolak'   => '-',
                    ];
                    $catatan = $defaultKet[$g];
                }
            ?>
                <tr data-grup="<?= $g ?>">
                    <td><?= $no++ ?></td>
                    <td><?= $tgl ? date('d M Y', strtotime($tgl)) : '-' ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($row['kategori_bantuan'] ?? '-') ?></td>
                    <td>Rp <?= number_format((float)($row['nominal_permohonan'] ?? 0), 0, ',', '.') ?></td>
                    <td>
                        <span class="vb-pill <?= $b['class'] ?>">
                            <i class="fa-solid <?= $b['icon'] ?>"></i> <?= $b['label'] ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?= htmlspecialchars($catatan) ?></td>
                    <td class="text-center text-nowrap">
                        <form method="POST" class="d-inline" onsubmit="return confirm('Tolak pengajuan ini?');">
                            <input type="hidden" name="id_pengajuan" value="<?= $idP ?>">
                            <input type="hidden" name="status_baru" value="Ditolak">
                            <button type="submit" name="aksi_verifikasi" class="btn btn-sm btn-danger rounded-pill px-3" <?= $g === 'ditolak' ? 'disabled' : '' ?>>
                                Ditolak
                            </button>
                        </form>
                        <form method="POST" class="d-inline" onsubmit="return confirm('Setujui pengajuan ini?');">
                            <input type="hidden" name="id_pengajuan" value="<?= $idP ?>">
                            <input type="hidden" name="status_baru" value="Disetujui">
                            <button type="submit" name="aksi_verifikasi" class="btn btn-sm btn-success rounded-pill px-3" <?= $g === 'disetujui' ? 'disabled' : '' ?>>
                                Disetujui
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            <tr id="vbKosong" class="d-none">
                <td colspan="7" class="text-center text-muted py-4">Tidak ada data pada kategori ini.</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
// Filter baris berdasarkan status
document.querySelectorAll('.vb-filter .btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.vb-filter .btn').forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var f = btn.dataset.filter, ada = 0;
        document.querySelectorAll('tbody tr[data-grup]').forEach(function (tr) {
            var tampil = (f === 'semua' || tr.dataset.grup === f);
            tr.style.display = tampil ? '' : 'none';
            if (tampil) ada++;
        });
        document.getElementById('vbKosong').classList.toggle('d-none', ada > 0);
    });
});
</script>