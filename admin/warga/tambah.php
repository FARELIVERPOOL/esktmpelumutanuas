<?php
$pesan = '';

if (isset($_POST['simpan'])) {
    $nik           = htmlspecialchars($_POST['nik']);
    $no_kk         = htmlspecialchars($_POST['no_kk']);
    $nama_lengkap  = htmlspecialchars($_POST['nama_lengkap']);
    $tempat_lahir  = htmlspecialchars($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama         = $_POST['agama'];
    $pekerjaan     = htmlspecialchars($_POST['pekerjaan']);
    $alamat        = htmlspecialchars($_POST['alamat']);
    $desil         = $_POST['desil'];

    $cekNik = $db->get('warga', ['nik' => $nik]);

    if ($cekNik) {
        $pesan = '<div class="alert alert-danger">NIK <strong>' . htmlspecialchars($nik) . '</strong> sudah terdaftar di sistem.</div>';
    } else {
        $data = [
            'nik'           => $nik,
            'no_kk'         => $no_kk,
            'nama_lengkap'  => $nama_lengkap,
            'tempat_lahir'  => $tempat_lahir,
            'tanggal_lahir' => $tanggal_lahir,
            'jenis_kelamin' => $jenis_kelamin,
            'agama'         => $agama,
            'pekerjaan'     => $pekerjaan,
            'alamat'        => $alamat,
            'desil'         => $desil
        ];

        $simpan = $db->insert('warga', $data);

        if ($simpan) {
            echo "<script>
                    alert('Data warga berhasil ditambahkan.');
                    window.location = 'index.php?p=warga';
                  </script>";
            exit;
        } else {
            $pesan = '<div class="alert alert-danger">Gagal menyimpan data warga. Silakan cek kembali inputan Anda.</div>';
        }
    }
}
?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Tambah Data Warga</h3>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="index.php?p=warga">Data Warga</a></li>
          <li class="breadcrumb-item active">Tambah</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Form Tambah Data Warga</h3>
      </div>

      <form method="post" action="">
        <div class="card-body">
          <?= $pesan; ?>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nik" class="form-label">NIK (16 Digit)</label>
              <input type="text" name="nik" id="nik" class="form-control" maxlength="16" minlength="16" required placeholder="Contoh: 3103000704077001">
            </div>

            <div class="col-md-6 mb-3">
              <label for="no_kk" class="form-label">Nomor KK (16 Digit)</label>
              <input type="text" name="no_kk" id="no_kk" class="form-control" maxlength="16" minlength="16" required placeholder="Masukkan 16 digit nomor KK">
            </div>

            <div class="col-md-6 mb-3">
              <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required placeholder="Nama sesuai KTP">
            </div>

            <div class="col-md-6 mb-3">
              <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
              <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" required placeholder="Contoh: Purbalingga">
            </div>

            <div class="col-md-6 mb-3">
              <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
              <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
              <label for="agama" class="form-label">Agama</label>
              <select name="agama" id="agama" class="form-select" required>
                <option value="">-- Pilih Agama --</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
              </select>
            </div>

            <div class="col-md-4 mb-3">
              <label for="pekerjaan" class="form-label">Pekerjaan</label>
              <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" required placeholder="Contoh: Petani, Buruh, Wiraswasta">
            </div>

            <div class="col-md-4 mb-3">
              <label for="desil" class="form-label">Kategori Desil</label>
              <select name="desil" id="desil" class="form-select" required>
                <option value="">-- Pilih Desil --</option>
                <?php for ($i = 1; $i <= 10; $i++): ?>
                  <option value="<?= $i; ?>">
                    Desil <?= $i; ?>
                  </option>
                <?php endfor; ?>
              </select>
            </div>

            <div class="col-12 mb-2">
              <label for="alamat" class="form-label">Alamat Lengkap</label>
              <textarea name="alamat" id="alamat" rows="2" class="form-control" required placeholder="Dusun, RT/RW"></textarea>
            </div>
          </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
          <a href="index.php?p=warga" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
          </a>
          <button type="submit" name="simpan" class="btn btn-success">
            <i class="bi bi-save me-1"></i> Simpan Data
          </button>
        </div>
      </form>
    </div>
  </div>
</div>