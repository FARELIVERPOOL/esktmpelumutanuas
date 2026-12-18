<?php
session_start();

if (!isset($_SESSION['warga'])) {
  header("location: ../login.php");
  exit;
}

require_once '../config.php';
$db = new Database();


$nik = isset($_SESSION['nik']) ? $_SESSION['nik'] : $_SESSION['user'];
$warga = $db->get("warga", ['nik' => $nik]);

$namaWarga = !empty($warga['nama_lengkap'])
  ? $warga['nama_lengkap']
  : (isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'Warga');

$p = isset($_GET['p']) ? $_GET['p'] : 'dashboard';
?>
<!doctype html>
<html lang="id" data-bs-theme="light" data-lte-color-mode="off">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Dashboard Warga - E-SKTM Pelumutan</title>
  <link rel="shortcut icon" href="../assets/images/esktm.png" type="image/png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource-variable/source-sans-3@5.3.1/index.css"
    crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css"
    crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    crossorigin="anonymous" />
  <link rel="stylesheet" href="../assets/css/adminlte.css" />
  <link rel="stylesheet" href="../assets/css/dashboard.css" />
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper">

    <!-- Navbar Atas -->
    <nav class="app-header navbar navbar-expand bg-body">
      <div class="container-fluid">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
              <i class="bi bi-list"></i>
            </a>
          </li>
          <li class="nav-item d-none d-md-block">
            <a href="../index.php" target="_blank" class="nav-link">Beranda Web</a>
          </li>
        </ul>

        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($namaWarga); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li class="px-3 py-2 border-bottom">
                <div class="fw-semibold"><?= htmlspecialchars($namaWarga); ?></div>
                <small class="text-muted">NIK: <?= htmlspecialchars($nik); ?></small>
              </li>
              <li>
                <a href="../logout.php" class="dropdown-item text-danger" onclick="return confirm('Yakin mau logout?')">
                  <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-desa shadow" data-bs-theme="dark">
      <div class="sidebar-brand">
        <a href="index.php" class="brand-link">
          <!-- <img src="../assets/images/favicon.png" alt="Logo" class="brand-image" /> -->
          <span class="brand-text fw-semibold">E-SKTM Pelumutan</span>
        </a>
      </div>

      <div class="sidebar-wrapper">
        <nav class="mt-2">
          <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
            <li class="nav-item">
              <a href="index.php?p=dashboard" class="nav-link <?= ($p == 'dashboard') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-speedometer2"></i>
                <p>Dashboard</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="index.php?p=ajukan" class="nav-link <?= ($p == 'ajukan') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-file-earmark-plus"></i>
                <p>Ajukan SKTM</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="index.php?p=riwayat" class="nav-link <?= ($p == 'riwayat') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-clock-history"></i>
                <p>Riwayat Pengajuan</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../logout.php" class="nav-link" onclick="return confirm('Yakin mau logout?')">
                <i class="nav-icon bi bi-box-arrow-left"></i>
                <p>Logout</p>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </aside>

    <!-- Konten Utama -->
    <main class="app-main">
      <?php require_once 'route.php'; ?>
    </main>

    <!-- Footer -->
    <footer class="app-footer">
      <strong>&copy; 2026 E-SKTM Desa Pelumutan.</strong>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
  <script src="../assets/js/adminlte.js"></script>
</body>

</html>