<?php
session_start();

// Jika sudah login, langsung ke dashboard
// login.php (Baris 10)
if (isset($_SESSION['user_email'])) {
    header('Location: dashboard.php'); exit; // <--- UBAH KE DASHBOARD
}

$dirData  = __DIR__ . '/data';
$fileUser = $dirData . '/users.txt';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? strtolower(trim($_POST['email'])) : '';
    $pass  = isset($_POST['password']) ? $_POST['password'] : '';

    if ($email === '' || $pass === '') {
        $msg = 'Email dan password wajib diisi.';
    } else {
        $found = false; $nama = ''; $hash = '';
        if (file_exists($fileUser)) {
            $fh = fopen($fileUser, 'r');
            if ($fh) {
                while (($line = fgets($fh)) !== false) {
                    $line = trim($line);
                    if ($line === '') continue;
                    $parts = explode(';', $line);
                    if (count($parts) < 3) continue;
                    list($e, $n, $h) = $parts;
                    if ($e === $email) { $found = true; $nama = $n; $hash = $h; break; }
                }
                fclose($fh);
            }
        }

        if (!$found) {
            $msg = 'Akun tidak ditemukan.';
        } elseif (!password_verify($pass, $hash)) {
            $msg = 'Password salah.';
        // login.php (Baris 45)
// ...
        } else {
            // sukses
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name']  = $nama;
            header('Location: dashboard.php'); exit; // <--- UBAH KE DASHBOARD
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Karyawan</title>
   <link rel="stylesheet" href="Style.css">
</head>
<body>
  <h2>Login Karyawan CoffeeShop</h2>

  <?php if ($msg !== ''): ?>
   <?php if ($msg !== ''): ?>
    <p class="message <?php echo strpos($msg, 'berhasil') !== false ? 'success' : 'error'; ?>"><?php echo htmlspecialchars($msg); ?></p>
  <?php endif; ?>
  <?php endif; ?>

  <form method="POST" action="login.php" autocomplete="off">
    <p>Email: <input type="email" name="email" required></p>
    <p>Password: <input type="password" name="password" required></p>
    <p>
      <button type="submit">Masuk</button>
      <a href="register.php">Belum punya akun? ya registrasi lah</a>
    </p>
  </form>
</body>
</html>
