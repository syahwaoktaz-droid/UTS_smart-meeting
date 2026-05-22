<?php
include '../../config/database.php';
include '../../includes/header.php';

$data = mysqli_query($conn, "SELECT * FROM m_ruangan");
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .card-custom {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        h2 {
            color: black;
            text-shadow: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            transition: transform 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
        }
        
        table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        thead tr {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        thead th {
            font-weight: bold;
            border: none;
        }
        
        tbody tr {
            transition: background 0.3s;
        }
        
        tbody tr:hover {
            background: #f8f9fa !important;
        }
        
        .btn-warning {
            background: #f59e0b;
            border: none;
            color: white;
        }
        
        .btn-danger {
            background: #ef4444;
            border: none;
        }
        
        .btn-warning:hover, .btn-danger:hover {
            transform: translateY(-2px);
        }
        
        .kapasitas-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .kapasitas-bagus {
            background: #d1fae5;
            color: #065f46;
        }
        
        .kapasitas-sedang {
            background: #fef3c7;
            color: #92400e;
        }
        
        .kapasitas-penuh {
            background: #fee2e2;
            color: #991b1b;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .table-container {
            animation: fadeIn 0.5s ease;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="card-custom">
        <h2 class="mb-4">
            <i class="fas fa-building me-2"></i>
            Data Ruangan
        </h2>

        <a href="tambah.php" class="btn btn-primary mb-3">
            <i class="fas fa-plus me-2"></i> Tambah Ruangan
        </a>

        <div class="table-container">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Ruangan</th>
                        <th>Kapasitas</th>
                        <th>Fasilitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                while($row = mysqli_fetch_assoc($data)) :
                    $kapasitas = $row['kapasitas'];
                    $badge_class = 'kapasitas-bagus';
                    if($kapasitas > 10) {
                        $badge_class = 'kapasitas-penuh';
                    } elseif($kapasitas >= 7) {
                        $badge_class = 'kapasitas-sedang';
                    }
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <i class="fas fa-door-open me-2" style="color: #667eea;"></i>
                            <?= $row['nama_ruangan'] ?>
                        </td>
                        <td>
                            <span class="kapasitas-badge <?= $badge_class ?>">
                                <i class="fas fa-users me-1"></i>
                                <?= $row['kapasitas'] ?> orang
                                <?php if($kapasitas > 10): ?>
                                    <i class="fas fa-exclamation-triangle ms-1"></i>
                                <?php endif; ?>
                            </span>
                        </td>
                        <td>
                            <i class="fas fa-clipboard-list me-2" style="color: #10b981;"></i>
                            <?= nl2br($row['fasilitas']) ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_ruangan'] ?>"
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?= $row['id_ruangan'] ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<?php include '../../includes/footer.php'; ?>