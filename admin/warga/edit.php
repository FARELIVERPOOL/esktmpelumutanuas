<?php
$nik = isset($_GET['nik']) ? $_GET['nik'] : '';
$warga = $db->get('warga', ['nik' => $nik]);

if (!$warga) {
    echo "<script>
            alert('Data warga tidak ditemukan.');
            window.location = 'index.php?p=warga';
          </script>";
    exit;
}

$desilAsli = $warga['desil'];
$pesan     = '';

if (isset($_POST['simpan'])) {
    $desilBaru = $_POST['desil'];

    $data = [
        'no_kk'         => htmlspecialchars($_POST['no_kk']),
        'nama_lengkap'  => htmlspecialchars($_POST['nama_lengkap']),
        'tempat_lahir'  => htmlspecialchars($_POST['tempat_lahir']),
        'tanggal_lahir' => $_POST['tanggal_lahir'],
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'agama'         => $_POST['agama'],
        'pekerjaan'     => htmlspecialchars($_POST['pekerjaan']),
        'alamat'        => htmlspecialchars($_POST['alamat']),
        'desil'         => $desilBaru
    ];

    $update = $db->save('warga', $data, ['nik' => $nik]);

    if ($update !== false) {
        // Rekam ke log_desil hanya jika Desil berubah
        if ($desilAsli != $desilBaru) {
            $db->insert('log_desil', [
                'nik'        => $nik,
                'desil_lama' => $desilAsli,
                'desil_baru' => $desilBaru,
                'petugas'    => isset($namaAdmin) ? $namaAdmin : 'Admin'
            ]);
        }

        echo "<script>
                alert('Data warga berhasil diperbarui.');
                window.location = 'index.php?p=warga';
              </script>";
        exit;
    } else {
        $pesan = '<div class="alert alert-danger">Gagal memperbarui data warga.</div>';
    }
}
?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Edit Data Warga</h3>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="index.php?p=warga">Data Warga</a></li>
          <li class="breadcrumb-item active">Edit</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Form Edit Data Warga</h3>
      </div>

      <form method="post" action="">
        <div class="card-body">
          <?= $pesan; ?>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nik" class="form-label">NIK</label>
              <input type="text" id="nik" class="form-control bg-light" value="<?= $warga['nik']; ?>" readonly>
              <div class="form-text">NIK tidak dapat diubah karena menjadi identitas utama warga.</div>
            </div>

            <div class="col-md-6 mb-3">
              <label for="no_kk" class="form-label">Nomor KK (16 Digit)</label>
              <input type="text" name="no_kk" id="no_kk" class="form-control" maxlength="16" minlength="16" required
                     value="<?= $warga['no_kk']; ?>">
            </div>

            <div class="col-md-6 mb-3">
              <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required
                     value="<?= $warga['nama_lengkap']; ?>">
            </div>

            <div class="col-md-6 mb-3">
              <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>
                <option value="Laki-laki" <?= $warga['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="Perempuan" <?= $warga['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
              <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" required
                     value="<?= $warga['tempat_lahir']; ?>">
            </div>

            <div class="col-md-6 mb-3">
              <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
              <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required
                     value="<?= $warga['tanggal_lahir']; ?>">
            </div>

            <div class="col-md-4 mb-3">
              <label for="agama" class="form-label">Agama</label>
              <select name="agama" id="agama" class="form-select" required>
                <?php
                $daftarAgama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
                foreach ($daftarAgama as $agm):
                ?>
                  <option value="<?= $agm; ?>" <?= $warga['agama'] == $agm ? 'selected' : ''; ?>>
                    <?= $agm; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-4 mb-3">
              <label for="pekerjaan" class="form-label">Pekerjaan</label>
              <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" required
                     value="<?= $warga['pekerjaan']; ?>">
            </div>

            <div class="col-md-4 mb-3">
              <label for="desil" class="form-label">Kategori Desil</label>
              <select name="desil" id="desil" class="form-select" required>
                <?php for ($i = 1; $i <= 10; $i++): ?>
                  <option value="<?= $i; ?>" <?= ($warga['desil'] == $i) ? 'selected' : ''; ?>>
                    Desil <?= $i; ?>
                  </option>
                <?php endfor; ?>
              </select>
            </div>

            <div class="col-12 mb-2">
              <label for="alamat" class="form-label">Alamat Lengkap</label>
              <textarea name="alamat" id="alamat" rows="2" class="form-control" required><?= $warga['alamat']; ?></textarea>
            </div>
          </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
          <a href="index.php?p=warga" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
          </a>
          <button type="submit" name="simpan" class="btn btn-success">
            <i class="bi bi-save me-1"></i> Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
