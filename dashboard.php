<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header('Location: login.php'); 
    exit;
}
$email = $_SESSION['user_email'];
$nama  = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : $email;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - CoffeeShop Elegance</title>
  <link rel="stylesheet" href="Style.css">
  <style>
    .dashboard-header {
        background: linear-gradient(135deg, var(--primary-color), var(--dark-bg));
        color: white;
        padding: 40px 0;
        text-align: center;
        margin-bottom: 30px;
        border-bottom: 5px solid var(--gold);
    }

    .welcome-section {
        text-align: center;
        padding: 30px;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        margin-bottom: 30px;
        border-left: 5px solid var(--gold);
    }

    .user-avatar {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--gold), var(--accent-color));
        border-radius: 50%;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: var(--border-radius);
        text-align: center;
        box-shadow: var(--shadow);
        transition: var(--transition);
        border-top: 4px solid var(--gold);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: var(--primary-color);
        margin: 10px 0;
    }

    .stat-label {
        color: var(--text-color);
        font-size: 0.9rem;
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin: 30px 0;
    }

    .action-card {
        background: white;
        padding: 25px;
        border-radius: var(--border-radius);
        text-align: center;
        box-shadow: var(--shadow);
        transition: var(--transition);
        cursor: pointer;
        border: 1px solid var(--secondary-color);
    }

    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        border-color: var(--gold);
    }

    .action-icon {
        font-size: 2.5rem;
        margin-bottom: 15px;
        color: var(--primary-color);
    }

    .recent-activity {
        background: white;
        padding: 25px;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        margin-top: 30px;
    }

    .activity-item {
        display: flex;
        align-items: center;
        padding: 15px;
        border-bottom: 1px solid var(--secondary-color);
        transition: var(--transition);
    }

    .activity-item:hover {
        background: rgba(210, 180, 140, 0.1);
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        background: var(--light-bg);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: var(--primary-color);
    }

    .logout-section {
        text-align: center;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid var(--secondary-color);
    }
  </style>
</head>
<body>
  <header>
    <div class="container">
      <h1>☕ Dashboard Karyawan</h1>
      <p>CoffeeShop Elegance - Management System</p>
    </div>
  </header>

  <nav>
    <div class="container">
      <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="dashboard.php" style="background-color: var(--gold); color: var(--text-color);">Dashboard</a></li>
        <li><a href="form_kasir_sederhana.html">Kasir</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <div class="container">
    <!-- Welcome Section -->
    <div class="welcome-section fade-in">
      <div class="user-avatar">
        <?php echo strtoupper(substr($nama, 0, 1)); ?>
      </div>
      <h2>Selamat Datang, <span style="color: var(--primary-color);"><?php echo htmlspecialchars($nama); ?></span>! 👋</h2>
      <p style="color: var(--text-color); margin: 10px 0 20px;">
        <small><?php echo htmlspecialchars($email); ?></small>
      </p>
      <p style="color: var(--dark-bg); font-style: italic;">
        "Hari yang indah untuk menyajikan kopi terbaik"
      </p>
    </div>

    <!-- Statistics Grid -->
    <div class="stats-grid">
      <div class="stat-card fade-in">
        <div class="stat-icon">📊</div>
        <div class="stat-number">12</div>
        <div class="stat-label">Transaksi Hari Ini</div>
      </div>
      
      <div class="stat-card fade-in">
        <div class="stat-icon">💰</div>
        <div class="stat-number">Rp 2.4M</div>
        <div class="stat-label">Pendapatan Bulan Ini</div>
      </div>
      
      <div class="stat-card fade-in">
        <div class="stat-icon">☕</div>
        <div class="stat-number">156</div>
        <div class="stat-label">Cup Terjual</div>
      </div>
      
      <div class="stat-card fade-in">
        <div class="stat-icon">⭐</div>
        <div class="stat-number">4.8</div>
        <div class="stat-label">Rating Pelanggan</div>
      </div>
    </div>

    <!-- Quick Actions -->
    <h3 class="ornament" style="margin: 40px 0 20px;">Aksi Cepat</h3>
    <div class="quick-actions">
      <div class="action-card fade-in" onclick="window.location.href='form_kasir_sederhana.html'">
        <div class="action-icon">💵</div>
        <h4>Transaksi Baru</h4>
        <p>Buat transaksi kasir baru</p>
      </div>
      
      <div class="action-card fade-in" onclick="window.location.href='#'">
        <div class="action-icon">📋</div>
        <h4>Lihat Laporan</h4>
        <p>Rekap transaksi harian</p>
      </div>
      
      <div class="action-card fade-in" onclick="window.location.href='#'">
        <div class="action-icon">📦</div>
        <h4>Kelola Stok</h4>
        <p>Update inventory barang</p>
      </div>
      
      <div class="action-card fade-in" onclick="window.location.href='#'">
        <div class="action-icon">👥</div>
        <h4>Data Pelanggan</h4>
        <p>Kelola database customer</p>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="recent-activity fade-in">
      <h3 style="color: var(--primary-color); margin-bottom: 20px;">📝 Aktivitas Terbaru</h3>
      
      <div class="activity-item">
        <div class="activity-icon">💵</div>
        <div>
          <strong>Transaksi #TRX-0012</strong>
          <p>Americano (2x) - Rp 40,000 • 5 menit lalu</p>
        </div>
      </div>
      
      <div class="activity-item">
        <div class="activity-icon">💵</div>
        <div>
          <strong>Transaksi #TRX-0011</strong>
          <p>Cappuccino + Croissant - Rp 38,000 • 15 menit lalu</p>
        </div>
      </div>
      
      <div class="activity-item">
        <div class="activity-icon">👤</div>
        <div>
          <strong>Login Berhasil</strong>
          <p>Anda masuk ke sistem • 1 jam lalu</p>
        </div>
      </div>
      
      <div class="activity-item">
        <div class="activity-icon">📊</div>
        <div>
          <strong>Laporan Harian</strong>
          <p>Pendapatan hari ini: Rp 450,000 • 2 jam lalu</p>
        </div>
      </div>
    </div>

    <!-- Logout Section -->
    <div class="logout-section">
      <p style="margin-bottom: 15px; color: var(--text-color);">
        Selesai bekerja hari ini?
      </p>
      <form method="post" action="logout.php" style="display: inline;">
        <button type="submit" class="btn" style="background-color: #e74c3c;">
          🚪 Logout
        </button>
      </form>
    </div>
  </div>

  <footer>
    <div class="container">
      <p>&copy; 2024 CoffeeShop Elegance. Selamat bekerja, <?php echo htmlspecialchars(explode(' ', $nama)[0]); ?>! ☕</p>
    </div>
  </footer>

  <script>
    // Animasi tambahan untuk dashboard
    document.addEventListener('DOMContentLoaded', function() {
      // Counter animation untuk statistics
      const statNumbers = document.querySelectorAll('.stat-number');
      statNumbers.forEach(stat => {
        const target = parseInt(stat.textContent.replace(/[^\d]/g, ''));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
          current += step;
          if (current >= target) {
            current = target;
            clearInterval(timer);
          }
          
          if (stat.textContent.includes('Rp')) {
            stat.textContent = 'Rp ' + Math.floor(current).toLocaleString('id-ID');
          } else if (stat.textContent.includes('.')) {
            stat.textContent = current.toFixed(1);
          } else {
            stat.textContent = Math.floor(current);
          }
        }, 16);
      });

      // Add click effects to action cards
      const actionCards = document.querySelectorAll('.action-card');
      actionCards.forEach(card => {
        card.addEventListener('click', function() {
          this.style.transform = 'scale(0.95)';
          setTimeout(() => {
            this.style.transform = '';
          }, 150);
        });
      });
    });
  </script>
</body>
</html>