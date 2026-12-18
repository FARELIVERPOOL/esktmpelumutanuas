<?php
$daftarWarga = $db->sql("SELECT nik, nama_lengkap, desil FROM warga ORDER BY nama_lengkap ASC");
if (!$daftarWarga) {
    $daftarWarga = [];
}
$pesan = '';

$romawi   = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
$tahun    = date('Y');
$jmlTahun = $db->sql("SELECT id_pengajuan FROM pengajuan_sktm WHERE status='Disetujui' AND YEAR(tanggal_verifikasi)='$tahun'");

if ($jmlTahun) {
    $urut = count($jmlTahun) + 1;
} else {
    $urut = 1;
}

if ($urut < 10) {
    $noUrut = '00' . $urut;
} elseif ($urut < 100) {
    $noUrut = '0' . $urut;
} else {
    $noUrut = $urut;
}

$saranNomor = '400/' . $noUrut . '/' . $romawi[date('n')] . '/' . $tahun;

if (isset($_POST['simpan'])) {
    $nik          = $_POST['nik'];
    $keperluan    = $_POST['keperluan'];
    $alasanDetail = $_POST['alasan_detail'];
    $nomor        = $_POST['nomor_surat'];
    $catatan      = $_POST['catatan_admin'];

    if ($catatan == '') {
        $catatan = 'Pengajuan langsung di kantor desa.';
    }

    $warga    = $db->get('warga', ['nik' => $nik]);
    $cekNomor = $db->get('pengajuan_sktm', ['nomor_surat' => $nomor]);

    if (!$warga) {
        $pesan = '<div class="alert alert-danger">Data warga wajib dipilih.</div>';
    } elseif ($keperluan == '' || $alasanDetail == '' || $nomor == '') {
        $pesan = '<div class="alert alert-danger">Keperluan, alasan detail, dan nomor surat wajib diisi.</div>';
    } elseif ($cekNomor) {
        $pesan = '<div class="alert alert-danger">Nomor surat sudah digunakan.</div>';
    } else {
        $now = date('Y-m-d H:i:s');

        $dataInsert = [
            'nik'                  => $nik,
            'desil_saat_pengajuan' => $warga['desil'],
            'keperluan'            => $keperluan,
            'alasan_detail'        => $alasanDetail,
            'file_kk'              => '',
            'file_surat_rt_rw'     => '',
            'file_bukti_tambahan'  => '',
            'status'               => 'Disetujui',
            'nomor_surat'          => $nomor,
            'catatan_admin'        => $catatan,
            'tanggal_pengajuan'    => $now,
            'tanggal_verifikasi'   => $now
        ];

        if ($db->insert('pengajuan_sktm', $dataInsert)) {
            echo "<script>
                    alert('SKTM berhasil dibuat dan langsung disetujui!');
                    window.location = 'index.php?p=pengajuan';
                  </script>";
            exit;
        } else {
            $pesan = '<div class="alert alert-danger">Gagal menyimpan data SKTM ke database.</div>';
        }
    }
}
?>

<div class="app-content-header">
  <div class="container-fluid d-flex align-items-center">
    <h3 class="mb-0">Buat SKTM Warga</h3>
    <a href="index.php?p=pengajuan" class="btn btn-secondary btn-sm ms-auto">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title mb-0">Form Pembuatan SKTM Langsung (Tatap Muka)</h3>
      </div>

      <form method="post">
        <div class="card-body">
          <?= $pesan; ?>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Pilih Warga *</label>
              <select name="nik" class="form-select" required>
                <option value="">-- Pilih Warga --</option>
                <?php foreach ($daftarWarga as $w): ?>
                  <option value="<?= $w['nik']; ?>">
                    <?= $w['nik']; ?> - <?= $w['nama_lengkap']; ?> (Desil <?= $w['desil']; ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Nomor Surat *</label>
              <input type="text" name="nomor_surat" class="form-control" required value="<?= $saranNomor; ?>">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Keperluan SKTM *</label>
              <select name="keperluan" class="form-select" required>
                <option value="">-- Pilih Keperluan --</option>
                <option value="Pendidikan / Beasiswa / KIP">Pendidikan / Beasiswa / KIP</option>
                <option value="Bantuan Kesehatan / BPJS / Rumah Sakit">Bantuan Kesehatan / BPJS / Rumah Sakit</option>
                <option value="Bantuan Sosial">Bantuan Sosial</option>
                <option value="Keringanan Biaya Administrasi">Keringanan Biaya Administrasi</option>
                <option value="Keperluan Lainnya">Keperluan Lainnya</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Keterangan / Alasan Detail *</label>
              <input type="text" name="alasan_detail" class="form-control" required
                     placeholder="Contoh: Syarat daftar ulang kuliah / berobat di RSUD">
            </div>

            <div class="col-12">
              <label class="form-label">Catatan Petugas <small class="text-muted">(opsional)</small></label>
              <input type="text" name="catatan_admin" class="form-control"
                     placeholder="Default: Pengajuan langsung di kantor desa.">
            </div>
          </div>
        </div>

        <div class="card-footer d-flex justify-content-end">
          <button type="submit" name="simpan" class="btn btn-success">
            <i class="bi bi-check-circle me-1"></i> Simpan & Setujui
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
