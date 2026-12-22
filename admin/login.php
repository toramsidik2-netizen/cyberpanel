<?php
session_start();
include("../fungsi/koneksi.php");

// Set zona waktu ke "Asia/Jakarta"
date_default_timezone_set('Asia/Jakarta');

$username = "";
$password = "";
$err = "";

if (isset($_POST['Login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  if ($username == '' || $password == '') {
    $err = "Silahkan Masukan User Name Dan Password.";
  } else {
    $sql1 = "SELECT * FROM master_admin WHERE username = '$username'";
    $q1 = mysqli_query($koneksi, $sql1);
    $r1 = mysqli_fetch_array($q1);
    $n1 = mysqli_num_rows($q1);

    if ($n1 < 1) {
      $err = "Username tidak ditemukan";
    } elseif ($r1['password'] != md5($password)) {
      $err = "Password yang kamu masukkan tidak sesuai";
    } elseif ($r1['status_login'] == 'login') {
      $err = "Akun sedang digunakan";
    } else {
      // Login berhasil, simpan username ke dalam sesi
      $_SESSION['admin_username'] = $username;

      // Tambahkan tanggal dan waktu saat login
      $tanggal_login = date('Y-m-d H:i:s');

      // Update last_login di database
      $sql3 = "UPDATE master_admin SET last_login = '$tanggal_login' WHERE username = '$username'";
      mysqli_query($koneksi, $sql3);

      // Update status_login di database menjadi "login"
      $sql2 = "UPDATE master_admin SET status_login = '' WHERE username = '$username'";
      mysqli_query($koneksi, $sql2);

      // Arahkan pengguna ke halaman index
      header("Location: Dashboard");
      exit();
    }
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Cyber Panel — Variant B</title>
  <link rel="icon" href="../assets/img/cyberpanel.png" />

  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

  <style>
    :root {
      --bg-1: #f6f8ff;
      --bg-2: #eef6ff;
      --accent: #6c63ff;
      --muted: #6b7280;
      --glass: rgba(255, 255, 255, 0.6);
    }

    * {
      box-sizing: border-box
    }

    body {
      margin: 0;
      min-height: 100vh;
      background: url("../assets/img/bgbg.jpg") no-repeat center center/cover;
      font-family: Inter, ui-sans-serif, system-ui, Segoe UI, Roboto, 'Helvetica Neue', Arial
    }

    .wrap {
      display: flex;
      gap: 40px;
      align-items: center;
      justify-content: center;
      padding: 48px
    }

    .card {
      width: 100%;
      max-width: 980px;
      display: grid;
      grid-template-columns: 1fr 420px;
      gap: 30px;
      align-items: center;
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.75), rgba(255, 255, 255, 0.6));
      border-radius: 20px;
      padding: 28px;
      box-shadow: 0 10px 40px rgba(16, 24, 40, 0.12);
      backdrop-filter: blur(8px);
      border: 1px solid rgba(108, 99, 255, 0.08);
    }

    /* left side: illustration / welcome */
    .hero {
      padding: 18px
    }

    .badge {
      display: inline-flex;
      gap: 10px;
      align-items: center;
      background: linear-gradient(90deg, #fff, #f8f9ff);
      padding: 8px 12px;
      border-radius: 999px;
      border: 1px solid rgba(99, 102, 241, 0.12);
      width: max-content
    }

    .badge ion-icon {
      color: var(--accent);
      font-size: 18px
    }

    .headline {
      margin-top: 18px;
      font-weight: 700;
      font-size: 26px;
      color: #0f172a
    }

    .sub {
      margin-top: 12px;
      color: var(--muted);
      line-height: 1.5
    }

    .illustration {
      margin-top: 20px;
      width: 100%;
      height: 220px;
      background: linear-gradient(135deg, rgba(108, 99, 255, 0.08), rgba(99, 102, 241, 0.02));
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center
    }

    /* right side: form */
    .panel {
      padding: 10px
    }

    .form {
      background: #fff;
      border-radius: 14px;
      padding: 20px;
      border: 1px solid rgba(16, 24, 40, 0.04)
    }

    .form h3 {
      margin: 0 0 8px 0;
      color: #0f172a
    }

    .form p {
      margin: 0 0 18px 0;
      color: var(--muted)
    }

    .field {
      position: relative;
      margin-bottom: 16px
    }

    .field input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 10px;
      border: 1px solid rgba(15, 23, 42, 0.06);
      outline: none;
      background: transparent
    }

    .field input:focus {
      box-shadow: 0 6px 18px rgba(99, 102, 241, 0.14);
      border-color: rgba(108, 99, 255, 0.5)
    }

    .actions {
      display: flex;
      gap: 12px;
      align-items: center
    }

    .btn {
      flex: 1;
      padding: 12px;
      border-radius: 10px;
      border: none;
      background: linear-gradient(90deg, var(--accent), #8b7bff);
      color: #fff;
      font-weight: 600;
      cursor: pointer
    }

    .btn.secondary {
      background: transparent;
      border: 1px solid rgba(15, 23, 42, 0.06);
      color: #0f172a
    }

    .meta {
      margin-top: 12px;
      font-size: 13px;
      color: var(--muted);
      text-align: center
    }

    /* responsive */
    @media (max-width:980px) {
      .card {
        grid-template-columns: 1fr;
      }

      .illustration {
        height: 160px
      }
    }

    .illustration {
      width: 100%;
      height: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .illustration img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 20px;
    }
  </style>
</head>

<body>
  <div class="wrap">
    <div class="card">
      <div class="hero">
        <div class="badge"><ion-icon name="sparkles"></ion-icon>
          <div style="font-weight:600;color:#111">Welcome Back</div>
        </div>
        <div class="headline">Access your dashboard — fast, secure, reliable</div>

        <div class="illustration">
          <img src="data:image/jpeg;base64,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" alt="illustration" />
        </div>

      </div>

      <div class="panel">
        <div class="form">
          <h3>Sign in</h3>
          <p>Enter your credentials to unlock the control panel.</p>

          <form method="POST" action="">
            <?php if (!empty($err)) { ?>
              <div style="background:#FFF6F6;border:1px solid #FFD6D6;padding:10px;border-radius:8px;color:#7b1212;margin-bottom:12px"><?= $err ?></div>
            <?php } ?>

            <div class="field">
              <input type="text" name="username" placeholder="Username" value="<?= $username ?>" required />
            </div>

            <div class="field">
              <input type="password" name="password" placeholder="Password" required />
            </div>

            <div class="actions">
              <button class="btn" name="Login" type="submit">Sign in</button>
              <button class="btn secondary" type="button" onclick="alert('Bantuan login belum dikonfigurasi')">Help</button>
            </div>

            <div class="meta">© 2023 Izuna • Need an account? Contact admin</div>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>

</html>