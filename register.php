<?php
// ---- SETUP PENYIMPANAN ----
$dirData  = __DIR__ . '/data';
$fileUser = $dirData . '/users.txt';
if (!is_dir($dirData)) { mkdir($dirData, 0777, true); }
if (!file_exists($fileUser)) { touch($fileUser); }

// ---- PROSES FORM ----
$msg = '';
$msgType = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = isset($_POST['nama'])  ? trim($_POST['nama'])  : '';
    $email = isset($_POST['email']) ? strtolower(trim($_POST['email'])) : '';
    $pass  = isset($_POST['password']) ? $_POST['password'] : '';

    if ($nama === '' || $email === '' || $pass === '') {
        $msg = 'Semua kolom wajib diisi.';
        $msgType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = 'Format email tidak valid.';
        $msgType = 'error';
    } else {
        // cek duplikasi email
        $exists = false;
        $fh = fopen($fileUser, 'r');
        if ($fh) {
            while (($line = fgets($fh)) !== false) {
                $line = trim($line);
                if ($line === '') continue;
                list($e,) = explode(';', $line, 2);
                if ($e === $email) { $exists = true; break; }
            }
            fclose($fh);
        }

        if ($exists) {
            $msg = 'Email sudah terdaftar.';
            $msgType = 'error';
        } else {
            // simpan user baru
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $fhw = fopen($fileUser, 'a');
            if ($fhw && flock($fhw, LOCK_EX)) {
                fwrite($fhw, $email . ';' . $nama . ';' . $hash . PHP_EOL);
                flock($fhw, LOCK_UN);
                fclose($fhw);
                $msg = 'Registrasi berhasil! Silakan login.';
                $msgType = 'success';
            } else {
                $msg = 'Gagal menyimpan data. Coba lagi.';
                $msgType = 'error';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi Karyawan - CoffeeShop</title>
  <link rel="stylesheet" href="Style.css">
</head>
<body>
  <div class="container">
    <div class="logo"></div>
    <h2>Registrasi Karyawan</h2>

    <?php if ($msg !== ''): ?>
      <div class="alert alert-<?php echo $msgType; ?>">
        <?php if ($msg !== ''): ?>
    <p class="message <?php echo strpos($msg, 'berhasil') !== false ? 'success' : 'error'; ?>"><?php echo htmlspecialchars($msg); ?></p>
    <?php endif; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="register.php" autocomplete="off">
      <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="contoh@email.com" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
      </div>

      <p>
        <button type="submit" data-original-text="Daftar">Daftar</button>
      </p>
      
      <p style="text-align: center; margin-top: 20px;">
        <a href="login.php">Sudah punya akun? Login di sini</a>
      </p>
    </form>
  </div>

  <script src="script.js"></script>
</body>
</html>