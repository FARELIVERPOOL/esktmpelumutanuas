<?php
session_start();

if (isset($_POST['clogin'])) {
    $tuser = $_POST['tuser'];
    $tpass = $_POST['tpass'];

    require_once 'config.php';
    $db = new Database();

    $d = $db->get("users", ['username' => $tuser]);

    if ($d && password_verify($tpass, $d['password'])) {
        $role = $d['role'];

        $_SESSION[$role] = true;
        $_SESSION['user'] = $d['user'];
        $_SESSION['nama_lengkap'] = $d['nama_lengkap'];
        $_SESSION['nik'] = $d['nik'];

        header("location: ./$role");
        exit;
    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <title>Login - E-SKTM</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
     <link rel="shortcut icon" href="assets/images/esktm.png" type="image/png">
    <link rel="stylesheet" href="assets/css/auth.css">
    <link rel="stylesheet" href="assets/css/adminlte.css">

  </head>
  <body>
    <section class="ftco-section">
      <div class="cl-container">
        <div class="cl-row cl-justify-content-center">
          <div class="cl-col-md-12 cl-col-lg-10">
            <div class="wrap cl-d-md-flex">

              <!-- Panel Kanan -->
              <div class="cl-text-wrap cl-p-4 cl-p-lg-5 cl-text-center cl-d-flex cl-align-items-center cl-order-md-last">
                <div class="text cl-w-100">
                  <h2>Layanan E-SKTM</h2>
                  <p>Belum punya akun warga?</p>
                  <a href="registrasi.php" class="cl-btn text-decoration-none btn-white btn-outline-white">Daftar Akun</a>
                </div>
              </div>

              <!-- Panel Kiri (Form Login) -->
              <div class="login-wrap cl-p-4 cl-p-lg-5">
                <div class="cl-d-flex">
                  <div class="cl-w-100">
                    <h3 class="cl-mb-4" style="color: #14532D;">Login</h3>
                  </div>
                </div>

                <form action="" method="POST" class="signin-form">
                  <div class="cl-form-group cl-mb-3">
                    <label class="label" for="tuser">NIK</label>
                    <input type="text" id="tuser" name="tuser" class="cl-form-control" placeholder="Masukkan Username atau NIK" required>
                  </div>

                  <div class="cl-form-group cl-mb-3">
                    <label class="label" for="tpass">Password</label>
                    <input type="password" id="tpass" name="tpass" class="cl-form-control" placeholder="Password" required>
                  </div>

                  <div class="cl-form-group">
                    <button type="submit" name="clogin" value="1" class="cl-form-control cl-btn cl-btn-primary submit cl-px-3">Login</button>
                  </div>

                  <div class="cl-form-group cl-d-md-flex">
                  
                    <div class="cl-w-50 cl-text-md-left">
                      <a href="index.php">Kembali ke Beranda</a>
                    </div>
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