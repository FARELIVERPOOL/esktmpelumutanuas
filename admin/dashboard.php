<?php
$totalWarga     = count($db->show('warga'));
$totalPengajuan = count($db->show('pengajuan_sktm'));
$totalMenunggu  = $db->countWhere('pengajuan_sktm', ['status' => 'Menunggu']);
$totalDisetujui = $db->countWhere('pengajuan_sktm', ['status' => 'Disetujui']);

$terbaru = $db->sql("SELECT p.*, w.nama_lengkap, w.desil 
                     FROM pengajuan_sktm p 
                     LEFT JOIN warga w ON p.nik = w.nik 
                     ORDER BY p.id_pengajuan DESC 
                     LIMIT 10");

?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Dashboard</h3>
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
            <i class="bi bi-people-fill"></i>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">Data Warga</span>
            <span class="info-box-number"><?= $totalWarga; ?></span>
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
            <span class="info-box-number"><?= $totalPengajuan; ?></span>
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

    <!-- Tabel Pengajuan Terbaru -->
    <div class="card mt-2">
      <div class="card-header">
        <h3 class="card-title">Pengajuan SKTM Terbaru</h3>
        <div class="card-tools">
          <a href="index.php?p=pengajuan" class="btn btn-sm btn-success">Lihat Semua</a>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped mb-0">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>NIK</th>
              <th>Nama Warga</th>
              <th>Desil</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($terbaru)): ?>
              <tr>
                <td colspan="5" class="text-center text-muted py-3">Belum ada pengajuan masuk.</td>
              </tr>
            <?php else: ?>
              <?php $no = 1; foreach ($terbaru as $row): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $row['nik']; ?></td>
                  <td><?= $row['nama_lengkap']; ?></td>
                  <td>Desil <?= $row['desil']; ?></td>
                  <td>
                    <?php
                      $st = $row['status'];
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