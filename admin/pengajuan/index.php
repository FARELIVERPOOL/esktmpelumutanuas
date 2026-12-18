<?php
$daftarPengajuan = $db->sql("
    SELECT p.*, w.nama_lengkap
    FROM pengajuan_sktm p
    JOIN warga w ON p.nik = w.nik
    ORDER BY FIELD(p.status, 'Menunggu', 'Disetujui', 'Ditolak'), p.id_pengajuan DESC
");

if (!$daftarPengajuan) {
  $daftarPengajuan = [];
}
?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Pengajuan SKTM</h3>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Pengajuan SKTM</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0">Daftar Permohonan SKTM Warga</h3>
        <a href="index.php?p=tambah-pengajuan" class="btn btn-sm btn-success ms-auto">
          <i class="bi bi-plus-lg me-1"></i> Buat SKTM
        </a>
      </div>

      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>Tanggal</th>
              <th>Pemohon</th>
              <th>Desil</th>
              <th>Keperluan</th>
              <th>Status</th>
              <th style="width: 160px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($daftarPengajuan)): ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-4">
                  Belum ada data pengajuan SKTM.
                </td>
              </tr>
            <?php else: ?>
              <?php $no = 1;
              foreach ($daftarPengajuan as $row): ?>
                <?php
                $st = $row['status'];
                $badge = 'secondary';
                if ($st == 'Menunggu')
                  $badge = 'warning';
                if ($st == 'Disetujui')
                  $badge = 'success';
                if ($st == 'Ditolak')
                  $badge = 'danger';

                $badgeDesil = ($row['desil_saat_pengajuan'] <= 4) ? 'success' : 'warning';
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td class="text-nowrap">
                    <?= date('d-m-Y', strtotime($row['tanggal_pengajuan'])); ?><br>
                    <small class="text-muted"><?= date('H:i', strtotime($row['tanggal_pengajuan'])); ?> WIB</small>
                  </td>
                  <td>
                    <div class="fw-semibold"><?= $row['nama_lengkap']; ?></div>
                    <small class="text-muted">NIK: <?= $row['nik']; ?></small>
                  </td>
                  <td>
                    <span class="badge text-bg-<?= $badgeDesil; ?>">
                      Desil <?= $row['desil_saat_pengajuan']; ?>
                    </span>
                  </td>
                  <td>
                    <div><?= $row['keperluan']; ?></div>
                  </td>
                  <td>
                    <span class="badge text-bg-<?= $badge; ?>"><?= $st; ?></span>
                  </td>
                  <td class="text-nowrap">
                    <a href="index.php?p=detail-pengajuan&id=<?= $row['id_pengajuan']; ?>"
                      class="btn btn-sm btn-info text-white">
                      <i class="bi bi-eye me-1"></i> Detail
                    </a>

                    <?php if ($st == 'Disetujui'): ?>
                      <a href="../cetak.php?id=<?= $row['id_pengajuan']; ?>" target="_blank" class="btn btn-sm btn-success">
                        <i class="bi bi-printer"></i> Cetak
                      </a>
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
