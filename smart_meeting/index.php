<?php
include 'config/database.php';
include 'includes/header.php';

// Hitung statistik
$total_ruangan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM m_ruangan"))['total'];

$ruangan_digunakan = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(DISTINCT id_ruang) as total 
    FROM t_booking 
    WHERE tanggal_rapat = CURDATE() AND status = 'Pinjam'
"))['total'];

$ruangan_tersedia = $total_ruangan - $ruangan_digunakan;

$total_karyawan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM m_karyawan"))['total'];
$total_booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM t_booking"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Meeting - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        /* Navbar Styling */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 0 0 20px 20px;
            padding: 15px 30px;
        }

        .navbar-custom .navbar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-custom .nav-link {
            color: #4a5568;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s ease;
        }

        .navbar-custom .nav-link:hover {
            color: #667eea;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            text-align: center;
            padding: 40px 20px 20px;
            color: white;
        }

        .hero-section h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .hero-section p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            padding: 20px;
            margin: 20px 0;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }

        .stat-card .icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .stat-card .number {
            font-size: 2.8rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 5px;
        }

        .stat-card .label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Card Warna Spesifik */
        .card-primary .icon { color: #667eea; }
        .card-success .icon { color: #10b981; }
        .card-danger .icon { color: #ef4444; }
        .card-info .icon { color: #3b82f6; }

        /* Menu Cards */
        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            padding: 20px;
            margin-top: 20px;
        }

        .menu-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .menu-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: height 0.3s ease;
            z-index: 0;
        }

        .menu-card:hover::after {
            height: 100%;
        }

        .menu-card:hover .menu-icon,
        .menu-card:hover .menu-title,
        .menu-card:hover .menu-desc {
            position: relative;
            z-index: 1;
            color: white !important;
        }

        .menu-card .menu-icon {
            font-size: 3.5rem;
            margin-bottom: 15px;
            color: #667eea;
        }

        .menu-card .menu-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .menu-card .menu-desc {
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 30px;
            color: white;
            margin-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            .menu-container {
                grid-template-columns: 1fr;
            }
            .hero-section h1 {
                font-size: 1.8rem;
            }
        }

        /* Animasi */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card, .menu-card {
            animation: fadeInUp 0.5s ease forwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-calendar-alt me-2"></i>
            Smart Meeting
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="fas fa-home me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="modules/ruangan/index.php">
                        <i class="fas fa-building me-1"></i> Ruangan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="modules/karyawan/index.php">
                        <i class="fas fa-users me-1"></i> Karyawan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="modules/booking/index.php">
                        <i class="fas fa-bookmark me-1"></i> Booking
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="modules/logs.php">
                        <i class="fas fa-history me-1"></i> Logs
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero-section">
    <h1>
        <i class="fas fa-chalkboard-user me-2"></i>
        Dashboard Smart Meeting
    </h1>
    <p>Kelola peminjaman ruangan meeting dengan mudah dan cepat</p>
</div>

<!-- Statistik Cards -->
<div class="container">
    <div class="stats-container">
        <div class="stat-card card-primary">
            <div class="icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="number"><?= $total_ruangan ?></div>
            <div class="label">Total Ruangan</div>
        </div>

        <div class="stat-card card-success">
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="number"><?= $ruangan_tersedia ?></div>
            <div class="label">Ruangan Tersedia</div>
            <small class="text-muted">Hari ini</small>
        </div>

        <div class="stat-card card-danger">
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="number"><?= $ruangan_digunakan ?></div>
            <div class="label">Ruangan Digunakan</div>
            <small class="text-muted">Hari ini</small>
        </div>

        <div class="stat-card card-info">
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="number"><?= $total_karyawan ?></div>
            <div class="label">Total Karyawan</div>
        </div>
    </div>

    <!-- Menu Cards -->
    <div class="menu-container">
        <a href="modules/ruangan/index.php" class="menu-card">
            <div class="menu-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="menu-title">Data Ruangan</div>
            <div class="menu-desc">Kelola data ruangan meeting</div>
        </a>

        <a href="modules/karyawan/index.php" class="menu-card">
            <div class="menu-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="menu-title">Data Karyawan</div>
            <div class="menu-desc">Kelola data karyawan perusahaan</div>
        </a>

        <a href="modules/booking/index.php" class="menu-card">
            <div class="menu-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="menu-title">Data Booking</div>
            <div class="menu-desc">Kelola peminjaman ruangan</div>
        </a>
    </div>
</div>

<!-- Footer -->
<div class="footer">
    <p>
        <i class="fas fa-calendar-alt me-2"></i>
        Smart Meeting System © <?= date('Y') ?> | 
        <i class="fas fa-building me-1"></i> Sistem Booking Ruang Meeting
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'includes/footer.php'; ?>