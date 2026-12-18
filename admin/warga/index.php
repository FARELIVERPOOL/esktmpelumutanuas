<?php

$semuaWarga = $db->show('warga');
if (!is_array($semuaWarga)) {
    $semuaWarga = [];
}

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
if ($cari !== '') {
    $kataKunci = strtolower($cari);
    $semuaWarga = array_values(array_filter($semuaWarga, function ($w) use ($kataKunci) {
        $gabungan = strtolower(
            ($w['nik'] ?? '') . ' ' .
            ($w['no_kk'] ?? '') . ' ' .
            ($w['nama_lengkap'] ?? '') . ' ' .
            ($w['alamat'] ?? '') . ' ' .
            'desil ' . ($w['desil'] ?? '')
        );
        return strpos($gabungan, $kataKunci) !== false;
    }));
}

// 2. Proses Pagination
$perHalaman   = 5;
$totalData    = count($semuaWarga);
$totalHalaman = max(1, ceil($totalData / $perHalaman));
$halaman      = isset($_GET['hal']) ? $_GET['hal'] : 1;
if ($halaman < 1) $halaman = 1;
if ($halaman > $totalHalaman) $halaman = $totalHalaman;

$offset    = ($halaman - 1) * $perHalaman;
$dataWarga = array_slice($semuaWarga, $offset, $perHalaman);

$mulaiData = ($totalData > 0) ? $offset + 1 : 0;
$akhirData = min($offset + $perHalaman, $totalData);
$queryCari = ($cari !== '') ? '&cari=' . urlencode($cari) : '';
?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Data Warga</h3>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Data Warga</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <div class="row align-items-center g-2">
          <div class="col-md-5">
            <h3 class="card-title mb-0">Daftar Warga Desa Pelumutan</h3>
          </div>

          <div class="col-md-7">
            <div class="d-flex flex-wrap justify-content-md-end gap-2">
              <!-- Form Search -->
              <form method="get" action="index.php" class="d-flex" role="search">
                <input type="hidden" name="p" value="warga">
                <div class="input-group input-group-sm">
                  <input type="text" name="cari" class="form-control"
                         placeholder="Cari NIK, KK, nama, desil..."
                         value="<?= $cari; ?>">
                  <button type="submit" class="btn btn-outline-secondary" title="Cari">
                    <i class="bi bi-search"></i>
                  </button>
                  <?php if ($cari !== ''): ?>
                    <a href="index.php?p=warga" class="btn btn-outline-danger" title="Reset Pencarian">
                      <i class="bi bi-x-lg"></i>
                    </a>
                  <?php endif; ?>
                </div>
              </form>

              <!-- Tombol Tambah -->
              <a href="index.php?p=tambah-warga" class="btn btn-sm btn-success">
                <i class="bi bi-plus-lg me-1"></i> Tambah Warga
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>NIK</th>
              <th>No. KK</th>
              <th>Nama Lengkap</th>
              <th>Alamat</th>
              <th>Desil</th>
              <th style="width: 145px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($dataWarga)): ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-4">
                  <?php if ($cari !== ''): ?>
                    Data warga dengan kata kunci <strong>"<?= $cari; ?>"</strong> tidak ditemukan.
                  <?php else: ?>
                    Belum ada data warga.
                  <?php endif; ?>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($dataWarga as $i => $w): ?>
                <tr>
                  <td><?= $offset + $i + 1; ?></td>
                  <td><?= $w['nik']; ?></td>
                  <td><?= $w['no_kk']; ?></td>
                  <td><?= $w['nama_lengkap']; ?></td>
                  <td><?= $w['alamat']; ?></td>
                  <td>
                    <?php $badgeDesil = ((int) $w['desil'] <= 4) ? 'success' : 'warning'; ?>
                    <span class="badge text-bg-<?= $badgeDesil; ?>">Desil <?= (int) $w['desil']; ?></span>
                  </td>
                  <td>
                    <button type="button" class="btn btn-sm btn-info text-white" title="Detail"
                            data-bs-toggle="modal" data-bs-target="#detailWarga<?= $i; ?>">
                      <i class="bi bi-eye"></i>
                    </button>
                    <a href="index.php?p=edit-warga&nik=<?= urlencode($w['nik']); ?>" class="btn btn-sm btn-warning" title="Edit">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="index.php?p=hapus-warga&nik=<?= urlencode($w['nik']); ?>" class="btn btn-sm btn-danger" title="Hapus"
                       onclick="return confirm('Yakin ingin menghapus data <?= $w['nama_lengkap']; ?>?')">
                      <i class="bi bi-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Footer: Info Jumlah Data & Pagination -->
      <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small class="text-muted">
          Menampilkan <?= $mulaiData; ?>–<?= $akhirData; ?> dari <?= $totalData; ?> data warga
        </small>

        <?php if ($totalHalaman > 1): ?>
          <nav aria-label="Navigasi halaman data warga">
            <ul class="pagination pagination-sm mb-0">
              <!-- Tombol Sebelumnya -->
              <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="index.php?p=warga<?= $queryCari; ?>&hal=<?= $halaman - 1; ?>">
                  &laquo;
                </a>
              </li>

              <!-- Nomor Halaman -->
              <?php for ($hal = 1; $hal <= $totalHalaman; $hal++): ?>
                <li class="page-item <?= ($hal == $halaman) ? 'active' : ''; ?>">
                  <a class="page-link" href="index.php?p=warga<?= $queryCari; ?>&hal=<?= $hal; ?>">
                    <?= $hal; ?>
                  </a>
                </li>
              <?php endfor; ?>

              <!-- Tombol Berikutnya -->
              <li class="page-item <?= ($halaman >= $totalHalaman) ? 'disabled' : ''; ?>">
                <a class="page-link" href="index.php?p=warga<?= $queryCari; ?>&hal=<?= $halaman + 1; ?>">
                  &raquo;
                </a>
              </li>
            </ul>
          </nav>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Warga (diletakkan di luar tabel agar tampilan rapi) -->
<?php foreach ($dataWarga as $i => $w): ?>
  <?php
    $desil      = $w['desil'] ?? 0;
    $badgeDesil = $desil <= 4 ? 'success' : 'warning';
    $tglLahir   = !empty($w['tanggal_lahir']) ? date('d-m-Y', strtotime($w['tanggal_lahir'])) : '-';
  ?>
  <div class="modal fade" id="detailWarga<?= $i; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="bi bi-person-vcard me-1"></i> Detail Data Warga
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body p-0">
          <table class="table table-sm table-striped mb-0">
            <tbody>
              <tr>
                <th class="ps-3" style="width: 38%;">NIK</th>
                <td class="pe-3"><?= $w['nik'] ?? '-'; ?></td>
              </tr>
              <tr>
                <th class="ps-3">Nomor KK</th>
                <td class="pe-3"><?= $w['no_kk'] ?? '-'; ?></td>
              </tr>
              <tr>
                <th class="ps-3">Nama Lengkap</th>
                <td class="pe-3 fw-semibold"><?= $w['nama_lengkap'] ?? '-'; ?></td>
              </tr>
              <tr>
                <th class="ps-3">Tempat, Tgl Lahir</th>
                <td class="pe-3"><?= $w['tempat_lahir'] ?? '-'; ?>, <?= $tglLahir; ?></td>
              </tr>
              <tr>
                <th class="ps-3">Jenis Kelamin</th>
                <td class="pe-3"><?= $w['jenis_kelamin'] ?? '-'; ?></td>
              </tr>
              <tr>
                <th class="ps-3">Agama</th>
                <td class="pe-3"><?= $w['agama'] ?? '-'; ?></td>
              </tr>
              <tr>
                <th class="ps-3">Pekerjaan</th>
                <td class="pe-3"><?= $w['pekerjaan'] ?? '-'; ?></td>
              </tr>
              <tr>
                <th class="ps-3">Alamat</th>
                <td class="pe-3"><?= $w['alamat'] ?? '-'; ?></td>
              </tr>
              <tr>
                <th class="ps-3">Kategori Desil</th>
                <td class="pe-3">
                  <span class="badge text-bg-<?= $badgeDesil; ?>">Desil <?= $desil; ?></span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="modal-footer">
          <a href="index.php?p=edit-warga&nik=<?= $w['nik']; ?>" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil-square me-1"></i> Edit Data
          </a>
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>
