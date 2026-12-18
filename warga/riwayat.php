<?php
$riwayat = $db->sql("SELECT * FROM pengajuan_sktm WHERE nik = '$nik' ORDER BY id_pengajuan DESC ");
if(!$riwayat){
    $riwatat = [];
}
$warnaStatus = ['Menunggu' => 'warning', 'Disetujui' => 'success', 'Ditolak' => 'danger'];
?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Riwayat Pengajuan</h3>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Riwayat Pengajuan</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">Daftar Pengajuan SKTM Saya</h3>
        <a href="index.php?p=ajukan" class="btn btn-sm ms-auto btn-success">
          <i class="bi bi-plus-lg me-1"></i> Ajukan SKTM
        </a>
      </div>

      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>Tanggal</th>
              <th>Keperluan</th>
              <th>Status</th>
              <th>Keterangan / Catatan</th>
              <th style="width: 140px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($riwayat)): ?>
              <tr>
                <td colspan="6" class="text-center text-muted py-4">
                  Belum ada riwayat pengajuan SKTM.
                </td>
              </tr>
            <?php else: ?>
              <?php $no = 1; foreach ($riwayat as $r): ?>
                <?php
                  $st    = $r['status'];
                  $badge = $warnaStatus[$st] ?? 'secondary';
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td class="text-nowrap">
                    <?= date('d-m-Y', strtotime($r['tanggal_pengajuan'])); ?><br>
                    <small class="text-muted"><?= date('H:i', strtotime($r['tanggal_pengajuan'])); ?> WIB</small>
                  </td>
                  <td>
                    <div class="fw-semibold"><?= $r['keperluan']; ?></div>
                    <small class="text-muted"><?= $r['alasan_detail']; ?></small>
                  </td>
                  <td>
                    <span class="badge text-bg-<?= $badge; ?>"><?= $st; ?></span>
                    <?php if ($st == 'Disetujui' && !empty($r['nomor_surat'])): ?>
                      <div><small class="text-success fw-semibold"><?= ($r['nomor_surat']); ?></small></div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if (!empty($r['catatan_admin'])): ?>
                      <span class="<?= $st == 'Ditolak' ? 'text-danger' : 'text-muted'; ?> small">
                        <?= $r['catatan_admin']; ?>
                      </span>
                    <?php else: ?>
                      <span class="text-muted small">-</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-nowrap">
                    <?php if ($st == 'Disetujui'): ?>
                      <a href="../cetak.php?id=<?= $r['id_pengajuan']; ?>" target="_blank" class="btn btn-sm btn-success">
                        <i class="bi bi-printer me-1"></i> Cetak
                      </a>
                    <?php elseif ($st == 'Ditolak'): ?>
                      <a href="index.php?p=ajukan" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-arrow-repeat me-1"></i> Ajukan Ulang
                      </a>
                    <?php else: ?>
                      <span class="text-muted small">Menunggu</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>