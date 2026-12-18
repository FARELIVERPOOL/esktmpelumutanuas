<?php
$desil = $warga['desil'];
$pesan = " ";

function uploadBerkas($namaInput, $awalan)
{
    $namaFIle = $_FILES[$namaInput]["name"];
    $ukuranFIle = $_FILES[$namaInput]["size"];
    $error = $_FILES[$namaInput]["error"];
    $tmpName = $_FILES[$namaInput]["tmp_name"];

    if ($error === 4) {
        return '';
    }
    $ekstensiValid = ['jpg', 'jpeg', 'png', 'pdf'];
    $pecah = explode('.', $namaFIle);
    $ekstensi = strtolower(end($pecah));

    if (!in_array($ekstensi, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, PNG, atau PDF!');</script>";
        return false;
    }
    if ($ukuranFIle > 2000000) {
        echo "<script>alert('Ukuran file terlalu besar! Maksimal 2 MB.');</script>";
        return false;
    }
    if (!is_dir('../uploads')) {
        mkdir('../uploads', 0777, true);
    }
    $namaBaru = $awalan . '-' . uniqid() . '.' . $ekstensi;
    move_uploaded_file($tmpName, '../uploads/' . $namaBaru);
    return $namaBaru;

}

if (isset($_POST['ajukan'])) {
    $keperluan = $_POST['keperluan'];
    $alasanDetail = $_POST['alasan_detail'];

    $fileKK = uploadBerkas('file_kk', 'kk_' . $nik);
    $fileRtRw = '';

    $fileTambahan = '';
    $uploadAman = true;

    if ($fileKK === false || $fileKK === '') {
        $uploadAman = false;
        $pesan = '<div class="alert alert-danger">Upload Kartu Keluarga (KK) wajib diisi dan sesuai ketentuan.</div>';
    }

    if ($uploadAman && $desil > 4) {
        $fileRtRw = uploadBerkas('file_surat_rt_rw', 'rtrw_' . $nik);

        $fileTambahan = uploadBerkas('file_bukti_tambahan', 'bukti_' . $nik);
        if ($fileRtRw === false || $fileRtRw === '' || $fileTambahan === false) {
            $uploadAman = false;

            foreach ([$fileKK, $fileRtRw, $fileTambahan] as $f) {
                if (!empty($f) && file_exists('../uploads/' . $f)) {
                    unlink('../uploads/' . $f);
                }
            }


            $pesan = '<div class="alert alert-danger">Berkas pendukung Desil 5–10 gagal diunggah. Pastikan format JPG/PNG/PDF dan ukuran maksimal 2 MB.</div>';
        }
    }
    if ($uploadAman) {
        

        $simpan = $db->insert('pengajuan_sktm', [
            'nik' => $nik,
            'desil_saat_pengajuan' => $desil,
            
            'keperluan' => $keperluan,
            'alasan_detail' => $alasanDetail,
            'file_kk' => $fileKK,
            'file_surat_rt_rw' => $fileRtRw,
           
            'file_bukti_tambahan' => $fileTambahan,
            'status' => 'Menunggu',
            'tanggal_pengajuan' => date('Y-m-d H:i:s')
        ]);

        if ($simpan) {
            echo "<script>
                    alert('Pengajuan SKTM berhasil dikirim!');
                    window.location = 'index.php?p=riwayat';
                  </script>";
            exit;
        } else {
            $pesan = '<div class="alert alert-danger">Gagal menyimpan pengajuan SKTM ke database.</div>';
        }
    }
}

?>




<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Ajukan SKTM</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Ajukan SKTM</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Permohonan Surat Keterangan Tidak Mampu</h3>
            </div>

            <form method="post" action="" enctype="multipart/form-data">
                <div class="card-body">
                    <?= $pesan; ?>

                    <div class="alert alert-light border mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                            <strong class="text-dark"><i class="bi bi-person-vcard me-1"></i> Data Pemohon</strong>
                            <span class="badge text-bg-secondary">Desil <?= $desil; ?></span>
                        </div>
                        <div class="row small text-muted">
                            <div class="col-md-6">
                                <div><strong>NIK:</strong> <?= $warga['nik']; ?></div>
                                <div><strong>Nama:</strong> <?= $warga['nama_lengkap']; ?></div>
                            </div>
                            <div class="col-md-6">
                                <div><strong>No. KK:</strong> <?= $warga['no_kk']; ?></div>
                                <div><strong>Alamat:</strong> <?= $warga['alamat']; ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Keperluan -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="keperluan" class="form-label">Keperluan SKTM *</label>
                            <select name="keperluan" id="keperluan" class="form-select" required>
                                <option value="">-- Pilih Keperluan --</option>
                                <option value="Pendidikan / Beasiswa / KIP">Pendidikan / Beasiswa / KIP</option>
                                <option value="Bantuan Kesehatan / BPJS / Rumah Sakit">Bantuan Kesehatan / BPJS / Rumah
                                    Sakit</option>
                                <option value="Bantuan Sosial">Bantuan Sosial</option>
                                <option value="Keringanan Biaya Administrasi">Keringanan Biaya Administrasi</option>
                                <option value="Keperluan Lainnya">Keperluan Lainnya</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="alasan_detail" class="form-label">Keterangan / Alasan Detail *</label>
                            <input type="text" name="alasan_detail" id="alasan_detail" class="form-control" required
                                placeholder="Contoh: Syarat daftar ulang kuliah / berobat di RSUD">
                        </div>
                    </div>

                    <hr>

                    <!-- Upload Berkas Dinamis Sesuai Desil -->
                    <h6 class="fw-semibold mb-1">Unggah Berkas Persyaratan</h6>
                    <p class="small text-muted mb-3">
                        Format file: <strong>JPG, JPEG, PNG, atau PDF</strong> (maksimal 2 MB per file).
                        <?php if ($desil <= 4): ?>
                            Kategori <strong>Desil <?= $desil; ?></strong> cukup melampirkan Kartu Keluarga (KK).
                        <?php else: ?>
                            Kategori <strong>Desil <?= $desil; ?></strong> wajib melampirkan berkas pendukung untuk
                            verifikasi petugas.
                        <?php endif; ?>
                    </p>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="file_kk" class="form-label">Foto / Scan Kartu Keluarga (KK) *</label>
                            <input type="file" name="file_kk" id="file_kk" class="form-control"
                                accept=".jpg,.jpeg,.png,.pdf" required>
                        </div>

                        <?php if ($desil >= 5): ?>
                            <div class="col-md-6 mb-3">
                                <label for="file_surat_rt_rw" class="form-label">Surat Pengantar RT/RW *</label>
                                <input type="file" name="file_surat_rt_rw" id="file_surat_rt_rw" class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf" required>
                            </div>



                            <div class="col-md-6 mb-3">
                                <label for="file_bukti_tambahan" class="form-label">
                                    Bukti Pendukung Tambahan <small class="text-muted">(opsional)</small>
                                </label>
                                <input type="file" name="file_bukti_tambahan" id="file_bukti_tambahan" class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf">
                                <div class="form-text">Misal: surat keterangan PHK, slip gaji, atau rincian biaya RS.</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a href="index.php?p=dashboard" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" name="ajukan" class="btn btn-success">
                        <i class="bi bi-send me-1"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>