<?php
$desil = isset($warga['desil']) ? $warga['desil'] : '';

$riwayatWarga = $db->sql("SELECT * FROM pengajuan_sktm WHERE nik = '$nik' ORDER BY id_pengajuan DESC");
if (!$riwayatWarga) {
    $riwayatWarga = [];
}

$totalAjuan     = count($riwayatWarga);
$totalMenunggu  = 0;
$totalDisetujui = 0;

foreach ($riwayatWarga as $r) {
    if ($r['status'] == 'Menunggu')  $totalMenunggu++;
    if ($r['status'] == 'Disetujui') $totalDisetujui++;
}

?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Dashboard Warga</h3>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <!-- 4 Info Box Standar AdminLTE -->
    <div class="row">
      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
          <span class="info-box-icon text-bg-success shadow-sm">
            <i class="bi bi-bar-chart-fill"></i>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">Kategori Desil</span>
            <span class="info-box-number">
              <?= ($desil != '') ? 'Desil ' . $desil : 'Belum Terdata'; ?>
            </span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
          <span class="info-box-icon text-bg-primary shadow-sm">
            <i class="bi bi-file-earmark-text-fill"></i>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">Total Pengajuan</span>
            <span class="info-box-number"><?= $totalAjuan; ?></span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
          <span class="info-box-icon text-bg-warning shadow-sm">
            <i class="bi bi-clock-history"></i>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">Menunggu</span>
            <span class="info-box-number"><?= $totalMenunggu; ?></span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
          <span class="info-box-icon text-bg-info shadow-sm">
            <i class="bi bi-check-circle-fill"></i>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">Disetujui</span>
            <span class="info-box-number"><?= $totalDisetujui; ?></span>
          </div>
        </div>
      </div>
    </div>

    <div class="card mt-2">
      <div class="card-header">
        <h3 class="card-title">Pengajuan SKTM Saya</h3>
        <div class="card-tools">
          <a href="index.php?p=ajukan" class="btn btn-sm btn-success">
            <i class="bi bi-plus-lg"></i> Ajukan SKTM
          </a>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped mb-0">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>Keperluan</th>
              <th>Tanggal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($riwayatWarga)): ?>
              <tr>
                <td colspan="4" class="text-center text-muted py-3">Belum ada riwayat pengajuan SKTM.</td>
              </tr>
            <?php else: ?>
              <?php $no = 1; foreach ($riwayatWarga as $r): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($r['keperluan']); ?></td>
                  <td><?= date('d-m-Y H:i', strtotime($r['tanggal_pengajuan'])); ?> WIB</td>
                  <td>
                    <?php
                      $st    = $r['status'];
                      $badge = 'secondary';
                      if ($st == 'Menunggu')  $badge = 'warning';
                      if ($st == 'Disetujui') $badge = 'success';
                      if ($st == 'Ditolak')   $badge = 'danger';
                    ?>
                    <span class="badge text-bg-<?= $badge; ?>"><?= $st; ?></span>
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