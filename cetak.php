<?php
session_start();

if (!isset($_SESSION['admin']) && !isset($_SESSION['warga'])) {
  header("location: login.php");
  exit;
}

require_once 'config.php';
$db = new Database();

$id = $_GET['id'] ?? '';
$hasil = is_numeric($id) ? $db->sql("
    SELECT p.*, w.no_kk, w.nama_lengkap, w.tempat_lahir, w.tanggal_lahir,
           w.jenis_kelamin, w.agama, w.pekerjaan, w.alamat
    FROM pengajuan_sktm p
    JOIN warga w ON p.nik = w.nik
    WHERE p.id_pengajuan = '$id'
") : [];

if (!$hasil) {
  exit("Data pengajuan SKTM tidak ditemukan.");
}

$data = $hasil[0];

if (!isset($_SESSION['admin'])) {
  $nikLogin = $_SESSION['nik'] ?? $_SESSION['user'];
  if ($data['nik'] != $nikLogin) {
    exit("Anda tidak memiliki akses untuk mencetak surat ini.");
  }
}

// Hanya surat yang sudah Disetujui yang boleh dicetak
if ($data['status'] != 'Disetujui') {
  exit("Surat belum disetujui sehingga belum dapat dicetak.");
}

function tglIndo($tgl)
{
  if (empty($tgl))
    return '-';
  $bulan = [
    '',
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
  ];
  $ts = strtotime($tgl);
  return date('j', $ts) . ' ' . $bulan[date('n', $ts)] . ' ' . date('Y', $ts);
}

$jk = ($data['jenis_kelamin'] == 'L') ? 'Laki-laki' : (($data['jenis_kelamin'] == 'P') ? 'Perempuan' : $data['jenis_kelamin']);
$tglSurat = tglIndo($data['tanggal_verifikasi'] ?: date('Y-m-d'));
$namaKades = 'Sunarto'; 
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>SKTM - <?= htmlspecialchars($data['nama_lengkap']); ?></title>
  <link rel="shortcut icon" href="assets/images/favicon.png" type="image/png">
  <style>
    body {
      font-family: "Times New Roman", serif;
      font-size: 12pt;
      line-height: 1.5;
      background: #e9ecef;
      margin: 0;
      padding: 20px 0;
    }

    .toolbar {
      width: 210mm;
      margin: 0 auto 12px;
      display: flex;
      justify-content: space-between;
      font-family: Arial, sans-serif;
    }

    .btn {
      padding: 8px 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 600;
      color: #fff;
    }

    .btn-cetak {
      background: #198754;
    }

    .btn-tutup {
      background: #6c757d;
    }

    .kertas {
      width: 210mm;
      min-height: 297mm;
      margin: 0 auto;
      padding: 20mm 22mm;
      background: #fff;
      box-sizing: border-box;
      box-shadow: 0 2px 10px rgba(0, 0, 0, .15);
    }

    .kop {
      display: flex;
      align-items: center;
      border-bottom: 3px double #000;
      padding-bottom: 10px;
      margin-bottom: 20px;
    }

    .kop img {
      width: 72px;
      margin-right: 15px;
    }

    .kop-teks {
      flex: 1;
      text-align: center;
      padding-right: 72px;
    }

    .kop-teks h3,
    .kop-teks h2,
    .kop-teks p {
      margin: 0;
      line-height: 1.25;
    }

    .kop-teks h3 {
      font-size: 13pt;
      text-transform: uppercase;
    }

    .kop-teks h2 {
      font-size: 16pt;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .kop-teks p {
      font-size: 10pt;
      font-style: italic;
      margin-top: 3px;
    }

    .judul {
      text-align: center;
      margin-bottom: 20px;
    }

    .judul h4 {
      margin: 0;
      font-size: 13pt;
      text-decoration: underline;
      text-transform: uppercase;
    }

    .judul p {
      margin: 4px 0 0;
    }

    .paragraf {
      text-align: justify;
      text-indent: 35px;
      margin: 0 0 12px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0 14px 25px;
    }

    td {
      padding: 3px 4px;
      vertical-align: top;
    }

    .ttd {
      margin-top: 35px;
      display: flex;
      justify-content: flex-end;
    }

    .ttd-box {
      width: 230px;
      text-align: center;
    }

    .ttd-box p {
      margin: 0;
    }

    .ttd-ruang {
      height: 75px;
    }

    @page {
      size: A4;
      margin: 0;
    }

    @media print {
      body {
        background: none;
        padding: 0;
      }

      .no-print {
        display: none !important;
      }

      .kertas {
        width: 100%;
        min-height: auto;
        box-shadow: none;
        padding: 18mm 22mm;
      }
    }
  </style>
</head>

<body>

  <div class="toolbar no-print">
    <button class="btn btn-tutup" onclick="window.close()">Tutup</button>
    <button class="btn btn-cetak" onclick="window.print()">Cetak / Simpan PDF</button>
  </div>

  <div class="kertas">
    <div class="kop">
      <img src="assets/images/pbg.jpg" alt="Logo">
      <div class="kop-teks">
        <h3>Pemerintah Kabupaten Purbalingga</h3>
        <h3>Kecamatan Kemangkon</h3>
        <h2>Desa Pelumutan</h2>
        <p>Alamat: Desa Pelumutan, Kec. Kemangkon, Kab. Purbalingga, Jawa Tengah</p>
      </div>
    </div>

    <div class="judul">
      <h4>Surat Keterangan Tidak Mampu</h4>
      <p>Nomor: <?= $data['nomor_surat']; ?></p>
    </div>

    <p class="paragraf">
      Yang bertanda tangan di bawah ini, Kepala Desa Pelumutan, Kecamatan Kemangkon,
      Kabupaten Purbalingga, menerangkan dengan sebenarnya bahwa:
    </p>

    <table>
      <tr>
        <td width="175">Nama Lengkap</td>
        <td width="15">:</td>
        <td><strong><?= $data['nama_lengkap']; ?></strong></td>
      </tr>
      <tr>
        <td>NIK</td>
        <td>:</td>
        <td><?= $data['nik']; ?></td>
      </tr>
      <tr>
        <td>Nomor KK</td>
        <td>:</td>
        <td><?= $data['no_kk']; ?></td>
      </tr>
      <tr>
        <td>Tempat, Tanggal Lahir</td>
        <td>:</td>
        <td><?= $data['tempat_lahir']; ?>, <?= tglIndo($data['tanggal_lahir']); ?></td>
      </tr>
      <tr>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td><?= $jk; ?></td>
      </tr>
      <tr>
        <td>Agama</td>
        <td>:</td>
        <td><?= $data['agama']; ?></td>
      </tr>
      <tr>
        <td>Pekerjaan</td>
        <td>:</td>
        <td><?= $data['pekerjaan']; ?></td>
      </tr>
      <tr>
        <td>Alamat</td>
        <td>:</td>
        <td><?= $data['alamat']; ?></td>
      </tr>
    </table>

    <p class="paragraf">
      Berdasarkan data kependudukan dan hasil verifikasi Pemerintah Desa Pelumutan, yang bersangkutan
      benar merupakan warga Desa Pelumutan yang tergolong keluarga kurang mampu / tidak mampu secara ekonomi.
    </p>

    <p class="paragraf">
      Surat keterangan ini diberikan untuk keperluan
      <strong><?= $data['keperluan']; ?></strong><?= !empty($data['alasan_detail']) ? ' (' . $data['alasan_detail'] . ')' : ''; ?>.
      Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.
    </p>

    <div class="ttd">
      <div class="ttd-box">
        <p>Pelumutan, <?= $tglSurat; ?></p>
        <p>Kepala Desa Pelumutan</p>
        <div class="ttd-ruang">
          <img src="assets/images/ttd.webp" alt="TTD" style="height: 70px;">
        </div>

        <p><strong><u><?= $namaKades; ?></u></strong></p>
      </div>
    </div>
  </div>

</body>

</html>