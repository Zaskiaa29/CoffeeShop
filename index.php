<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeShop - Old Money Elegance</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>☕ CoffeeShop Elegance</h1>
            <p>Where Classic Taste Meets Modern Comfort</p>
        </div>
    </header>

    <nav>
        <div class="container">
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <?php if (isset($_SESSION['user_email'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="form_kasir_sederhana.html">Kasir</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="container">
        <section class="card fade-in">
            <h2 class="ornament">Selamat Datang di CoffeeShop</h2>
            <p style="text-align: center; font-size: 1.2em; margin-bottom: 20px;">
                Nikmati pengalaman kopi premium dengan sentuhan klasik yang elegan.
            </p>
            
            <?php if (!isset($_SESSION['user_email'])): ?>
                <div style="text-align: center; margin: 30px 0;">
                    <a href="login.php" class="btn" style="margin-right: 15px;">Login Karyawan</a>
                    <a href="register.php" class="btn btn-secondary">Daftar Akun Baru</a>
                </div>
            <?php else: ?>
                <div style="text-align: center; margin: 30px 0;">
                    <p>Selamat datang kembali, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>!</p>
                    <a href="dashboard.php" class="btn">Ke Dashboard</a>
                    <a href="form_kasir_sederhana.html" class="btn btn-secondary">Buka Kasir</a>
                </div>
            <?php endif; ?>
        </section>

        <div class="menu-grid">
            <div class="menu-card fade-in">
                <h3>☕ Kopi Spesial</h3>
                <p>Racikan kopi premium dengan cita rasa autentik</p>
            </div>
            <div class="menu-card fade-in">
                <h3>🍵 Minuman Non-Kopi</h3>
                <p>Pilihan varian teh dan minuman segar lainnya</p>
            </div>
            <div class="menu-card fade-in">
                <h3>🥐 Pastry & Snack</h3>
                <p>Pendamping sempurna untuk kopi Anda</p>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 CoffeeShop Elegance. All rights reserved.</p>
            <p style="margin-top: 10px; font-style: italic;">Classic Taste, Modern Experience</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>