<?php
$p = isset($_GET['p']) ? $_GET['p'] : 'dashboard';

switch ($p) {
    case 'ajukan':
        require_once 'ajukan.php';
        break;
    case 'riwayat':
        require_once 'riwayat.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}