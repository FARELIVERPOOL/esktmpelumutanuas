<?php
$dataLog = $db->show('log_desil');
if (!$dataLog) {
    $dataLog = [];
}
?>

<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-0">Log Perubahan Desil</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title mb-0">Riwayat Perubahan Data Desil Warga</h3>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped mb-0">
          <thead>
            <tr>
              <th width="5%">No</th>
              <th>Waktu</th>
              <th>NIK</th>
              <th>Nama Warga</th>
              <th>Perubahan Desil</th>
              <th>Petugas</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$dataLog): ?>
              <tr>
                <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat perubahan desil.</td>
              </tr>
            <?php else: ?>
              <?php $no = 1; foreach ($dataLog as $row): ?>
                <?php
                $warga = $db->get('warga', ['nik' => $row['nik']]);
                $nama  = $warga ? $warga['nama_lengkap'] : '-';
                $warnaLama = ($row['desil_lama'] <= 4) ? 'success' : 'warning';
                $warnaBaru = ($row['desil_baru'] <= 4) ? 'success' : 'warning';
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= date('d-m-Y H:i', strtotime($row['waktu'])); ?> WIB</td>
                  <td><?= $row['nik']; ?></td>
                  <td><?= $nama; ?></td>
                  <td>
                    <span class="badge text-bg-<?= $warnaLama; ?>">Desil <?= $row['desil_lama']; ?></span>
                    <i class="bi bi-arrow-right mx-1"></i>
                    <span class="badge text-bg-<?= $warnaBaru; ?>">Desil <?= $row['desil_baru']; ?></span>
                  </td>
                  <td><?= $row['petugas']; ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
