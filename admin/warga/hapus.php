<?php
$nik = $_GET['nik'] ?? '';

if ($nik == '') {
    echo "<script>window.location = 'index.php?p=warga';</script>";
    exit;
}
$cekPengajuan = $db->sql("SELECT id_pengajuan FROM pengajuan_sktm WHERE nik = '$nik'");
if ($cekPengajuan) {
    echo "<script>
            alert('Data warga tidak dapat dihapus karena sudah memiliki riwayat pengajuan SKTM.');
            window.location = 'index.php?p=warga';
          </script>";
    exit;
}
$db->del('users', ['nik' => $nik]);

$hapus = $db->del('warga', ['nik' => $nik]);

if ($hapus) {
    echo "<script>
            alert('Data warga berhasil dihapus!');
            window.location = 'index.php?p=warga';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data warga.');
            window.location = 'index.php?p=warga';
          </script>";
}
exit;
