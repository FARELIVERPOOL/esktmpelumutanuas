<?php
session_start();
require_once 'config.php';
$db = new Database();

$error = "";
$sukses = "";

if (isset($_POST['register'])) {
    $nik = $_POST['nik'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if ($password != $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        $dataWarga = $db->get('warga', ['nik' => $nik]);

        if (!$dataWarga) {
            $error = "NIK tidak terdaftar sebagai warga desa ini.";
        } else {
           $sudahDaftar = $db->countWhere('users', ['nik' => $nik]);

            if ($sudahDaftar > 0) {
                $error = "NIK ini sudah memiliki akun. Silakan langsung login.";
            } else {
                $dataInsert = [
                    'username' => $nik,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'nama_lengkap' => $dataWarga['nama_lengkap'],
                    'role' => 'warga',
                    'nik' => $nik
                ];

                if ($db->insert('users', $dataInsert)) {
                    $sukses = "Registrasi berhasil atas nama <b>" . $dataWarga['nama_lengkap'] . "</b>! Silakan login.";
                } else {
                    $error = "Gagal menyimpan data akun.";
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <title>Daftar Akun - E-SKTM</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
     <link rel="shortcut icon" href="assets/images/esktm.png" type="image/png">
    <link rel="stylesheet" href="assets/css/adminlte.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>

<body>
    <section class="ftco-section">
        <div class="cl-container">
            <div class="cl-row cl-justify-content-center">
                <div class="cl-col-md-12 cl-col-lg-10">
                    <div class="wrap cl-d-md-flex">

                        <!-- Panel Kanan (Hijau) -->
                        <div
                            class="cl-text-wrap cl-p-4 cl-p-lg-5 cl-text-center cl-d-flex cl-align-items-center cl-order-md-last">
                            <div class="text cl-w-100">
                                <h2>Layanan E-SKTM</h2>
                                <p>Sudah punya akun warga?</p>
                                <a href="login.php" class="cl-btn text-decoration-none btn-white btn-outline-white">Login</a>
                            </div>
                        </div>

                        <!-- Panel Kiri (Form Register) -->
                        <div class="login-wrap cl-p-4 cl-p-lg-5">
                            <div class="cl-d-flex">
                                <div class="cl-w-100">
                                    <h2>Daftar Akun</h2>
                                </div>
                            </div>

                            <?php if ($error != ""): ?>
                                <div class="alert-box alert-error"><?= $error; ?></div>
                            <?php endif; ?>

                            <?php if ($sukses != ""): ?>
                                <div class="alert-box alert-sukses"><?= $sukses; ?></div>
                            <?php endif; ?>

                            <form action="" method="POST" class="signin-form">
                                <div class="cl-form-group cl-mb-3">
                                    <label class="label" for="nik">NIK (16 Digit)</label>
                                    <input type="text" id="nik" name="nik" class="cl-form-control" minlength="16"
                                        maxlength="16" placeholder="Masukkan 16 digit NIK" required>
                                </div>
                                <div class="cl-form-group cl-mb-3">
                                    <label class="label" for="password">Password</label>
                                    <input type="password" id="password" name="password" class="cl-form-control"
                                        minlength="6" placeholder="Minimal 6 karakter" required>
                                </div>
                                <div class="cl-form-group cl-mb-3">
                                    <label class="label" for="konfirmasi_password">Ulangi Password</label>
                                    <input type="password" id="konfirmasi_password" name="konfirmasi_password"
                                        class="cl-form-control" minlength="6" placeholder="Ketik ulang password"
                                        required>
                                </div>
                                <div class="cl-form-group">
                                    <button type="submit" name="register"
                                        class="cl-form-control cl-btn cl-btn-primary submit cl-px-3">Daftar</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>