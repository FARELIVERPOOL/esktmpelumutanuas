<?php
require_once 'config.php';
$db = new Database();

$sktmTerbit     = $db->countWhere('pengajuan_sktm', ['status' => 'Disetujui']);
$totalWarga     = count($db->show('warga'));
$totalAdmin     = $db->countWhere('users', ['role' => 'admin']);
?>

<!doctype html>
<html class="no-js" lang="id">

<head>
    <meta charset="utf-8">

    <title>E-SKTM Online - Desa Pelumutan</title>

    <meta name="description" content="Layanan Pengajuan Surat Keterangan Tidak Mampu (SKTM) Online Desa Pelumutan, Kecamatan Kemangkon, Kabupaten Purbalingga.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="assets/images/esktm.png" type="image/png">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css">
    <link rel="stylesheet" href="assets/css/bootstrap.4.5.2.min.css">
    <link rel="stylesheet" href="assets/css/default.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="preloader">
        <div class="loader">
            <div class="ytp-spinner">
                <div class="ytp-spinner-container">
                    <div class="ytp-spinner-rotator">
                        <div class="ytp-spinner-left">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                        <div class="ytp-spinner-right">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="header_area">
        <div class="header_navbar">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand" href="index.php">
                                <img src="assets/images/pltt.png" width="170" height="80" alt="Logo E-SKTM Pelumutan">
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                <ul id="nav" class="navbar-nav ml-auto align-items-lg-center">
                                    <li class="nav-item active">
                                        <a class="page-scroll" href="#home">Beranda</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#about">Tentang</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#services">Alur</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#syarat">Syarat Desil</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#contact">Kontak</a>
                                    </li>
                                    <li class="nav-item ml-lg-3">
                                        <a class="nav-btn-login" href="login.php">Masuk</a>
                                    </li>
                                </ul>
                            </div> <!-- navbar collapse -->
                        </nav> <!-- navbar -->
                    </div>
                </div>
            </div> <!-- container -->
        </div> <!-- header navbar -->

        <div id="home" class="header_slider">
            <div class="single_slider bg_cover d-flex align-items-center" style="background-image: url(assets/images/pelumutan.jfif)">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7 col-md-9">
                            <div class="slider_content">
                                <h2 class="slider_title wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.2s">Layanan Pembuatan SKTM <span>Online</span></h2>
                                <p class="wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.5s">Desa Pelumutan, Kec. Kemangkon, Kab. Purbalingga, Jawa Tengah 53381. Pengajuan lebih mudah, cepat, dan efesien.</p>
                                <div class="d-flex flex-wrap align-items-center wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.8s" style="gap: 12px;">
                                    <a href="registrasi.php" class="main-btn">Daftar &amp; Ajukan SKTM</a>
                                   
                                </div>
                            </div> <!-- slider content -->
                        </div>
                    </div>
                </div> <!-- container -->
            </div> <!-- single slider -->
        </div> <!-- header slider -->
    </section>
    <!--====== HEADER PART ENDS ======-->

    <!--====== ABOUT PART START ======-->
    <section id="about" class="about_area pt-120 pb-120">
        <div class="about_wrapper">
            <div class="about_image bg_cover" style="background-image: url(assets/images/balaidesaplt.jpeg)"></div>
            <div class="container">
                <div class="row justify-content-end">
                    <div class="col-lg-6">
                        <div class="about_content">
                            <div class="section_title">
                                <h3 class="title">Tentang Layanan <br><span>E-SKTM Pelumutan</span></h3>
                                <p>Layanan digital resmi Pemerintah Desa Pelumutan, Kecamatan Kemangkon, Kabupaten Purbalingga untuk mempermudah pengajuan Surat Keterangan Tidak Mampu (SKTM) secara online. Warga dapat mengajukan permohonan dari rumah dengan proses verifikasi yang lebih cepat, transparan, dan tanpa perlu antre lama di balai desa.</p>
                            </div>
                            <a href="#services" class="main-btn page-scroll">Lihat Alur Pengajuan</a>
                        </div> <!-- about content -->

                        <div class="about_counter d-flex flex-wrap">
                            <div class="single_counter counter_1 d-flex justify-content-center align-items-center wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.2s">
                                <div class="counter_wrapper">
                                    <span class="counter"><?= $sktmTerbit ?></span>
                                    <p>SKTM Diterbitkan</p>
                                </div>
                            </div>

                            <div class="single_counter counter_2 d-flex justify-content-center align-items-center wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.4s">
                                <div class="counter_wrapper">
                                    <span class="counter"><?= $totalWarga ?></span>
                                    <p>Warga Terlayani</p>
                                </div>
                            </div>

                            <div class="single_counter counter_2 d-flex justify-content-center align-items-center wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.6s">
                                <div class="counter_wrapper">
                                    <span class="counter">21</span>
                                    <p>Wilayah RT Tercakup</p>
                                </div>
                            </div>

                            <div class="single_counter counter_1 d-flex justify-content-center align-items-center wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.8s">
                                <div class="counter_wrapper">
                                    <span class="counter"><?= $totalAdmin ?></span>
                                    <p>Perangkat &amp; Verifikator</p>
                                </div>
                            </div>
                        </div> <!-- about_counter -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- about wrapper -->
    </section>
    <!--====== ABOUT PART ENDS ======-->

    <!--====== SERVICES / ALUR PART START ======-->
    <section id="services" class="services_area pt-110 pb-110">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section_title text-center pb-25">
                        <h3 class="title">Alur Pengajuan <span>Online</span></h3>
                        <p>Ikuti empat langkah mudah berikut untuk mengajukan Surat Keterangan Tidak Mampu dari rumah tanpa harus antre di balai desa.</p>
                    </div>
                </div>
            </div> <!-- row -->
            <div class="row">
                <div class="col-lg-3 col-sm-6 mb-4">
                    <div class="single_service text-center wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.2s">
                        <div class="services_icon">
                            <i class="lni lni-user"></i>
                        </div>
                        <div class="services_content">
                            <h4 class="title">1. Daftar &amp; Login</h4>
                            <p>Aktivasi akun warga menggunakan 16 digit NIK yang terdaftar di data kependudukan desa.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-4">
                    <div class="single_service text-center wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.4s">
                        <div class="services_icon">
                            <i class="lni lni-files"></i>
                        </div>
                        <div class="services_content">
                            <h4 class="title">2. Isi Data &amp; Berkas</h4>
                            <p>Pilih keperluan SKTM dan unggah berkas persyaratan otomatis sesuai kategori Desil Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-4">
                    <div class="single_service text-center wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.6s">
                        <div class="services_icon">
                            <i class="lni lni-checkmark-circle"></i>
                        </div>
                        <div class="services_content">
                            <h4 class="title">3. Verifikasi Desa</h4>
                            <p>Perangkat Desa Pelumutan memeriksa kelengkapan berkas dan memvalidasi permohonan Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-4">
                    <div class="single_service text-center wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.8s">
                        <div class="services_icon">
                            <i class="lni lni-download"></i>
                        </div>
                        <div class="services_content">
                            <h4 class="title">4. Cetak Surat</h4>
                            <p>Setelah status disetujui, dokumen SKTM bernomor surat resmi siap dicetak secara mandiri.</p>
                        </div>
                    </div>
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>
    <!--====== SERVICES / ALUR PART ENDS ======-->

    <!--====== SYARAT DESIL PART START ======-->
    <section id="syarat" class="syarat_area pt-110 pb-110">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section_title text-center pb-35">
                        <h3 class="title">Syarat Pengajuan Berdasarkan <span>Desil</span></h3>
                        <p>Sistem secara otomatis menyesuaikan kelengkapan berkas berdasarkan data Desil kesejahteraan warga Desa Pelumutan agar layanan lebih tepat sasaran.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Kartu Desil 1-4 -->
                <div class="col-lg-6 mb-4">
                    <div class="desil_card wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.2s">
                        <span class="badge-desil badge-desil-cepat">Desil 1 – 4 • Jalur Prioritas</span>
                        
                        <p class="mb-0">Diperuntukkan bagi warga yang telah tercatat dalam kategori prioritas data kesejahteraan desa.</p>
                        <ul class="desil_list">
                            <li><i class="lni lni-checkmark"></i> NIK terdaftar aktif pada database warga Desa Pelumutan.</li>
                            <li><i class="lni lni-checkmark"></i> Cukup mengunggah foto/scan <strong>Kartu Keluarga (KK)</strong>.</li>
                            <li><i class="lni lni-checkmark"></i> Mengisi keperluan pengajuan SKTM (pendidikan, kesehatan, dll.).</li>
                            <li><i class="lni lni-checkmark"></i> Tunggu sampai petugas memverifikasi pengajuan.</li>
                        </ul>
                    </div>
                </div>

                <!-- Kartu Desil 5-10 -->
                <div class="col-lg-6 mb-4">
                    <div class="desil_card desil_ketat wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.4s">
                        <span class="badge-desil badge-desil-ketat">Desil 5 – 10 • Verifikasi Lengkap</span>
                       
                        <p class="mb-0">Diperuntukkan bagi warga di luar kelompok prioritas yang sedang mengalami kondisi ekonomi mendesak.</p>
                        <ul class="desil_list">
                            <li><i class="lni lni-checkmark"></i> NIK terdaftar aktif pada database warga Desa Pelumutan.</li>
                            <li><i class="lni lni-checkmark"></i> Wajib mengunggah foto/scan <strong>Kartu Keluarga (KK)</strong>.</li>
                            <li><i class="lni lni-checkmark"></i> Wajib melampirkan <strong>berkas pendukung</strong> (Surat Pengantar RT/RW, atau surat keterangan penghasilan).</li>
                            <li><i class="lni lni-checkmark"></i> Mengisi keperluan pengajuan SKTM (pendidikan, kesehatan, dll.).</li>

                            <li><i class="lni lni-checkmark"></i> Tunggu sampai petugas memverifikasi pengajuan.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="registrasi.php" class="main-btn">Cek NIK &amp; Mulai Pengajuan</a>
            </div>
        </div>
    </section>
    <!--====== SYARAT DESIL PART ENDS ======-->

    <!--====== CONTACT / LAYANAN BALAI DESA PART START ======-->
    <section id="contact" class="contact_area pt-110 pb-110">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section_title text-center pb-35">
                        <h3 class="title">Kontak &amp; <span>Jam Layanan</span></h3>
                        <p>Butuh bantuan terkait pendaftaran NIK atau verifikasi berkas? Silakan hubungi petugas pelayanan atau datang langsung ke Balai Desa Pelumutan.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact_card wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.2s">
                        <div class="contact_icon">
                            <i class="lni lni-map-marker"></i>
                        </div>
                        <h5 class="mb-2" style="color: #14532D; font-weight: 700;">Alamat Balai Desa</h5>
                        <p class="mb-0">Desa Pelumutan, Kec. Kemangkon,<br>Kab. Purbalingga, Jawa Tengah 53381</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact_card wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.4s">
                        <div class="contact_icon">
                            <i class="lni lni-timer"></i>
                        </div>
                        <h5 class="mb-2" style="color: #14532D; font-weight: 700;">Jam Operasional</h5>
                        <p class="mb-0">Senin – Kamis: 08.00 – 17.00 WIB<br>Jumat: 08.00 – 16.00 WIB</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="contact_card wow fadeInUpBig" data-wow-duration="1.2s" data-wow-delay="0.6s">
                        <div class="contact_icon">
                            <i class="lni lni-phone"></i>
                        </div>
                        <h5 class="mb-2" style="color: #14532D; font-weight: 700;">Layanan Informasi</h5>
                        <p class="mb-0">instagram: pelumutan_official<br>Layanan Online: 24 Jam (Verifikasi Hari Kerja)</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== CONTACT PART ENDS ======-->

    <!--====== FOOTER PART START ======-->
    <section id="footer" class="footer_area">
        <div class="footer_widget pt-70 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 col-md-6">
                        <div class="footer_about mt-30">
                            <a href="index.php"><img src="assets/images/pltt.png" width="140" height="65" alt="Logo Desa Pelumutan"></a>
                            <p class="mt-3">Portal layanan digital resmi pengajuan Surat Keterangan Tidak Mampu (SKTM) Pemerintah Desa Pelumutan, Kecamatan Kemangkon, Kabupaten Purbalingga.</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="footer_link mt-30">
                            <h4 class="footer_title">Navigasi</h4>
                            <ul class="link">
                                <li><a class="page-scroll" href="#home">Beranda</a></li>
                                <li><a class="page-scroll" href="#about">Tentang Layanan</a></li>
                                <li><a class="page-scroll" href="#services">Alur Pengajuan</a></li>
                                <li><a class="page-scroll" href="#syarat">Syarat Desil</a></li>
                                <li><a class="page-scroll" href="#contact">Kontak Desa</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-12">
                        <div class="footer_link mt-30">
                            <h4 class="footer_title">Akses Portal</h4>
                            <ul class="link">
                                <li><a href="login.php">Login Warga / Petugas</a></li>
                                <li><a href="registrasi.php">Aktivasi Akun Warga (NIK)</a></li>
                            </ul>
                            <p class="mt-3" style="font-size: 13px;">Pastikan NIK Anda sudah terdaftar di database kependudukan Desa Pelumutan sebelum melakukan aktivasi akun.</p>
                        </div>
                    </div>
                </div> <!-- row -->

                <p class="text-center footer_copyright mb-0">
                    &copy; 2026 Pemerintah Desa Pelumutan — Layanan E-SKTM Online.
                </p>
            </div> <!-- container -->
        </div> <!-- footer widget -->
    </section>
    <!--====== FOOTER PART ENDS ======-->

    <!--====== BACK TO TOP PART START ======-->
    <a href="#" class="back-to-top"><i class="lni lni-chevron-up"></i></a>
    <!--====== BACK TO TOP PART ENDS ======-->

    <!--====== Jquery js ======-->
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/vendor/modernizr-3.7.1.min.js"></script>

    <!--====== Bootstrap js ======-->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.4.5.2.min.js"></script>

    <!--====== Scrolling Nav js ======-->
    <script src="assets/js/jquery.easing.min.js"></script>
    <script src="assets/js/scrolling-nav.js"></script>

    <!--====== Counter Up js ======-->
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>

    <!--====== Nice Select js ======-->
    <script src="assets/js/jquery.nice-select.min.js"></script>

    <!--====== WOW js ======-->
    <script src="assets/js/wow.min.js"></script>

    <!--====== Main js ======-->
    <script src="assets/js/main.js"></script>

</body>

</html>