<?php 
include("../admin/koneksi.php");

// Cek apakah user sudah login
if ($_SESSION['Username'] == "") {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['Username'];
$level = $_SESSION['Level'];

// Ambil data statistik dasar (hanya yang pasti ada)
$totalUser = $koneksi->query("SELECT COUNT(*) as total FROM user")->fetch_assoc()['total'];
$totalTransaksi = $koneksi->query("SELECT COUNT(*) as total FROM penjualan")->fetch_assoc()['total'];
$totalBarang = $koneksi->query("SELECT COUNT(*) as total FROM barang")->fetch_assoc()['total'];

// Hitung total keseluruhan
$totalKeseluruhan = $totalUser + $totalTransaksi + $totalBarang;

// Hitung persentase
$persenUser = $totalKeseluruhan > 0 ? round(($totalUser / $totalKeseluruhan) * 100, 2) : 0;
$persenTransaksi = $totalKeseluruhan > 0 ? round(($totalTransaksi / $totalKeseluruhan) * 100, 2) : 0;
$persenBarang = $totalKeseluruhan > 0 ? round(($totalBarang / $totalKeseluruhan) * 100, 2) : 0;

// Data tambahan yang aman
$waktuLogin = date('d/m/Y H:i:s');
$statusSistem = 'Online';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --info-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
            --shadow-hover: 0 20px 40px rgba(0,0,0,0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 40px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--primary-gradient);
        }

        .dashboard-header h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-message {
            background: var(--info-gradient);
            border: none;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            animation: slideInDown 0.8s ease-out;
        }

        .welcome-message .alert-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .welcome-message i {
            font-size: 2rem;
            color: #667eea;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            transition: height 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .stat-card:hover::before {
            height: 100%;
            opacity: 0.1;
        }

        .stat-card.primary::before {
            background: var(--primary-gradient);
        }

        .stat-card.success::before {
            background: var(--success-gradient);
        }

        .stat-card.warning::before {
            background: var(--warning-gradient);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #64748b;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-card.primary .stat-icon {
            background: var(--primary-gradient);
        }

        .stat-card.success .stat-icon {
            background: var(--success-gradient);
        }

        .stat-card.warning .stat-icon {
            background: var(--warning-gradient);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .stat-percentage {
            font-size: 0.9rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #f1f5f9;
            border-radius: 4px;
            margin-top: 15px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 2s ease-in-out;
            animation: progressAnimation 2s ease-in-out;
        }

        .stat-card.primary .progress-fill {
            background: var(--primary-gradient);
        }

        .stat-card.success .progress-fill {
            background: var(--success-gradient);
        }

        .stat-card.warning .progress-fill {
            background: var(--warning-gradient);
        }

        .additional-info {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow);
            margin-top: 30px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .info-item {
            text-align: center;
            padding: 20px;
            border-radius: 15px;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .info-item h4 {
            color: #475569;
            font-size: 0.9rem;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-item .value {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes progressAnimation {
            from {
                width: 0%;
            }
        }

        @keyframes countUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-number {
            animation: countUp 0.8s ease-out;
        }

        @media (max-width: 768px) {
            .dashboard-header h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }

        .loading-animation {
            display: inline-block;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            text-align: center;
        }

        .summary-card h3 {
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .summary-card .total-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <h1><i class="fas fa-chart-line"></i> Dashboard Admin</h1>
            <p class="text-muted">Kelola sistem Anda dengan mudah</p>
        </div>

        <!-- Welcome Message -->
        <div class="alert welcome-message">
            <div class="alert-content">
                <i class="fas fa-user-shield"></i>
                <div>
                    <strong>Selamat datang, <?php echo ucfirst($user); ?>!</strong><br>
                    <small>Anda login sebagai <strong><?php echo ucfirst($level); ?></strong></small>
                </div>
            </div>
        </div>

        <!-- Summary Card -->
        <div class="summary-card">
            <h3><i class="fas fa-database"></i> Total Data Sistem</h3>
            <div class="total-number loading-animation" data-target="<?php echo $totalKeseluruhan; ?>">0</div>
            <p>Total keseluruhan data dalam sistem</p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <!-- Total User -->
            <div class="stat-card primary">
                <div class="stat-header">
                    <h3 class="stat-title">Total User</h3>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-number loading-animation" data-target="<?php echo $totalUser; ?>">0</div>
                <div class="stat-percentage">
                    <i class="fas fa-chart-pie"></i>
                    <?php echo $persenUser; ?>% dari keseluruhan
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $persenUser; ?>%"></div>
                </div>
            </div>

            <!-- Total Transaksi -->
            <div class="stat-card success">
                <div class="stat-header">
                    <h3 class="stat-title">Total Transaksi</h3>
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
                <div class="stat-number loading-animation" data-target="<?php echo $totalTransaksi; ?>">0</div>
                <div class="stat-percentage">
                    <i class="fas fa-chart-pie"></i>
                    <?php echo $persenTransaksi; ?>% dari keseluruhan
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $persenTransaksi; ?>%"></div>
                </div>
            </div>

            <!-- Total Barang -->
            <div class="stat-card warning">
                <div class="stat-header">
                    <h3 class="stat-title">Total Barang</h3>
                    <div class="stat-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
                <div class="stat-number loading-animation" data-target="<?php echo $totalBarang; ?>">0</div>
                <div class="stat-percentage">
                    <i class="fas fa-chart-pie"></i>
                    <?php echo $persenBarang; ?>% dari keseluruhan
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $persenBarang; ?>%"></div>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="additional-info">
            <h3 class="mb-4 text-center">
                <i class="fas fa-info-circle"></i> Informasi Sistem
            </h3>
            <div class="info-grid">
                <div class="info-item">
                    <h4>Status Sistem</h4>
                    <div class="value text-success">
                        <i class="fas fa-check-circle"></i> <?php echo $statusSistem; ?>
                    </div>
                </div>
                <div class="info-item">
                    <h4>Waktu Login</h4>
                    <div class="value"><?php echo $waktuLogin; ?></div>
                </div>
                <div class="info-item">
                    <h4>Level Akses</h4>
                    <div class="value"><?php echo ucfirst($level); ?></div>
                </div>
                <div class="info-item">
                    <h4>User Aktif</h4>
                    <div class="value"><?php echo ucfirst($user); ?></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animasi counter untuk angka
        function animateCounter(element) {
            const target = parseInt(element.getAttribute('data-target')) || 0;
            const increment = target / 50;
            let current = 0;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current).toLocaleString();
            }, 40);
        }

        // Jalankan animasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.stat-number[data-target], .total-number[data-target]');
            
            // Delay untuk efek yang lebih menarik
            counters.forEach((counter, index) => {
                setTimeout(() => {
                    animateCounter(counter);
                }, index * 200);
            });

            // Animasi hover untuk kartu
            const cards = document.querySelectorAll('.stat-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Tampilkan pesan selamat datang
            setTimeout(() => {
                console.log('Dashboard berhasil dimuat untuk user: <?php echo $user; ?>');
            }, 1000);
        });

        // Refresh otomatis setiap 5 menit
        setInterval(() => {
            window.location.reload();
        }, 300000);
    </script>
</body>
</html>