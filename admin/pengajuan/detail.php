<?php
$id = $_GET['id'] ?? '';
$hasil = $db->sql("
    SELECT p.*, w.no_kk, w.nama_lengkap, w.tempat_lahir, w.tanggal_lahir,
           w.jenis_kelamin, w.agama, w.pekerjaan, w.alamat
    FROM pengajuan_sktm p
    JOIN warga w ON p.nik = w.nik
    WHERE p.id_pengajuan = '$id'
");

if (!$hasil) {
    echo "<script>alert('Data pengajuan tidak ditemukan.'); window.location='index.php?p=pengajuan';</script>";
    exit;
}

$data  = $hasil[0];
$st    = $data['status'];
$pesan = '';

if ($st == 'Menunggu' && (isset($_POST['setujui']) || isset($_POST['tolak']))) {
    $setujui = isset($_POST['setujui']);
    $nomor   = $_POST['nomor_surat'] ?? '';
    $catatan = $_POST['catatan_admin'] ?? '';

    if ($setujui && $nomor == '') {
        $pesan = '<div class="alert alert-danger">Nomor surat wajib diisi.</div>';
    } elseif ($setujui && $db->get('pengajuan_sktm', ['nomor_surat' => $nomor])) {
        $pesan = '<div class="alert alert-danger">Nomor surat sudah digunakan.</div>';
    } elseif (!$setujui && $catatan == '') {
        $pesan = '<div class="alert alert-danger">Alasan penolakan wajib diisi di Catatan Admin.</div>';
    } else {
        $update = [
            'status'             => $setujui ? 'Disetujui' : 'Ditolak',
            'catatan_admin'      => $catatan,
            'tanggal_verifikasi' => date('Y-m-d H:i:s')
        ];

        if ($setujui) {
            $update['nomor_surat'] = $nomor;
        }

        $admin = $db->get('users', ['username' => $_SESSION['user'] ?? '']);
        if ($admin) {
            $update['id_verifikator'] = $admin['id'];
        }

        if ($db->save('pengajuan_sktm', $update, ['id_pengajuan' => $id])) {
            $teks = $setujui ? 'disetujui' : 'ditolak';
            echo "<script>alert('Pengajuan SKTM berhasil $teks!'); window.location='index.php?p=detail-pengajuan&id=$id';</script>";
            exit;
        }
        $pesan = '<div class="alert alert-danger">Gagal menyimpan verifikasi ke database.</div>';
    }
}

$romawi   = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
$tahun    = date('Y');
$jmlTahun = $db->sql("SELECT id_pengajuan FROM pengajuan_sktm WHERE status='Disetujui' AND YEAR(tanggal_verifikasi)='$tahun'");

$urut = $jmlTahun ? count($jmlTahun) + 1 : 1;
if ($urut < 10) {
    $noUrut = '00' . $urut;
} elseif ($urut < 100) {
    $noUrut = '0' . $urut;
} else {
    $noUrut = $urut;
}
$saranNomor = '400/' . $noUrut . '/' . $romawi[date('n')] . '/' . $tahun;

$warnaStatus = ['Menunggu' => 'warning', 'Disetujui' => 'success', 'Ditolak' => 'danger'];
$badge       = $warnaStatus[$st] ?? 'secondary';
$jk          = ($data['jenis_kelamin'] == 'L') ? 'Laki-laki' : (($data['jenis_kelamin'] == 'P') ? 'Perempuan' : $data['jenis_kelamin']);

$berkas = [
    'Kartu Keluarga' => $data['file_kk'],
    'Surat RT/RW'    => $data['file_surat_rt_rw'],
    'Bukti Tambahan' => $data['file_bukti_tambahan']
];
?>

<div class="app-content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Detail & Verifikasi SKTM</h3>
        <div class="d-flex gap-2">
            <a href="index.php?p=pengajuan" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i>
                Kembali</a>
            <?php if ($st == 'Disetujui'): ?>
                <a href="../cetak.php?id=<?= $data['id_pengajuan']; ?>" target="_blank" class="btn btn-success btn-sm">
                    <i class="bi bi-printer"></i> Cetak SKTM
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <?= $pesan; ?>

        <div class="row">
            <div class="col-lg-6 mb-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Data Pemohon & Pengajuan</h3>
                        <div>
                            <span class="badge text-bg-<?= ($data['desil_saat_pengajuan'] <= 4) ? 'success' : 'warning'; ?>">
                                Desil <?= $data['desil_saat_pengajuan']; ?>
                            </span>
                            <span class="badge text-bg-<?= $badge; ?>"><?= $st; ?></span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0">
                            <tr>
                                <th width="36%" class="ps-3">NIK / No. KK</th>
                                <td><?= $data['nik']; ?> / <?= $data['no_kk']; ?></td>
                            </tr>
                            <tr>
                                <th class="ps-3">Nama Lengkap</th>
                                <td class="fw-semibold"><?= $data['nama_lengkap']; ?></td>
                            </tr>
                            <tr>
                                <th class="ps-3">TTL</th>
                                <td><?= $data['tempat_lahir']; ?>,
                                    <?= !empty($data['tanggal_lahir']) ? date('d-m-Y', strtotime($data['tanggal_lahir'])) : '-'; ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-3">JK / Agama</th>
                                <td><?= $jk; ?> / <?= $data['agama']; ?></td>
                            </tr>
                            <tr>
                                <th class="ps-3">Pekerjaan</th>
                                <td><?= $data['pekerjaan']; ?></td>
                            </tr>
                            <tr>
                                <th class="ps-3">Alamat</th>
                                <td><?= $data['alamat']; ?></td>
                            </tr>
                            <tr>
                                <th class="ps-3">Tgl Pengajuan</th>
                                <td><?= date('d-m-Y H:i', strtotime($data['tanggal_pengajuan'])); ?> WIB</td>
                            </tr>
                            <tr>
                                <th class="ps-3">Keperluan</th>
                                <td class="fw-semibold"><?= $data['keperluan']; ?></td>
                            </tr>
                            <tr>
                                <th class="ps-3">Alasan Detail</th>
                                <td><?= $data['alasan_detail']; ?></td>
                            </tr>
                            <?php if (!empty($data['nomor_surat'])): ?>
                                <tr>
                                    <th class="ps-3">Nomor Surat</th>
                                    <td class="fw-semibold text-success"><?= $data['nomor_surat']; ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($data['tanggal_verifikasi'])): ?>
                                <tr>
                                    <th class="ps-3">Tgl Verifikasi</th>
                                    <td><?= date('d-m-Y H:i', strtotime($data['tanggal_verifikasi'])); ?> WIB</td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($data['catatan_admin'])): ?>
                                <tr>
                                    <th class="ps-3">Catatan Admin</th>
                                    <td><?= $data['catatan_admin']; ?></td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-3">
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Berkas Lampiran</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php
                        $adaBerkas = false;
                        foreach ($berkas as $label => $file):
                            if (empty($file)) continue;
                            $adaBerkas = true;
                        ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-paperclip me-1 text-muted"></i> <?= $label; ?></span>
                                <a href="../uploads/<?= $file; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat
                                </a>
                            </div>
                        <?php endforeach; ?>

                        <?php if (!$adaBerkas): ?>
                            <div class="list-group-item text-muted small">
                                Tidak ada lampiran digital (diverifikasi langsung oleh petugas).
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($st == 'Menunggu'): ?>
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title mb-0">Verifikasi Petugas</h3>
                        </div>
                        <form method="post" class="card-body">
                            <div class="mb-2">
                                <label class="form-label fw-semibold small">Nomor Surat (jika disetujui)</label>
                                <input type="text" name="nomor_surat" class="form-control form-control-sm"
                                    value="<?= $_POST['nomor_surat'] ?? $saranNomor; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Catatan Admin (wajib jika ditolak)</label>
                                <textarea name="catatan_admin" rows="2" class="form-control form-control-sm"
                                    placeholder="Tulis catatan / alasan penolakan..."><?= $_POST['catatan_admin'] ?? ''; ?></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="setujui" class="btn btn-success btn-sm flex-fill"
                                    onclick="return confirm('Setujui pengajuan SKTM ini?')">
                                    <i class="bi bi-check-circle"></i> Setujui
                                </button>
                                <button type="submit" name="tolak" class="btn btn-danger btn-sm flex-fill"
                                    onclick="return confirm('Tolak pengajuan SKTM ini?')">
                                    <i class="bi bi-x-circle"></i> Tolak
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
