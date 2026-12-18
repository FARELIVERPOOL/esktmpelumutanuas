<?php
$p = isset($_GET['p']) ? $_GET['p'] : 'dashboard';

switch ($p) {
    case 'warga':
        require_once 'warga/index.php';
        break;

    case 'tambah-warga':
        require_once 'warga/tambah.php';
        break;

    case 'edit-warga':
        require_once 'warga/edit.php';
        break;

    case 'hapus-warga':
        require_once 'warga/hapus.php';
        break;

    case 'pengajuan':
        require_once 'pengajuan/index.php';
        break;
    case 'tambah-pengajuan':
        require_once 'pengajuan/tambah.php';
        break;

    case 'detail-pengajuan':
        require_once 'pengajuan/detail.php';
        break;
    case 'log-desil':
        require_once 'log_desil.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}