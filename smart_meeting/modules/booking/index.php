<?php
include '../../config/database.php';
include '../../includes/header.php';

$data = mysqli_query($conn, "
    SELECT b.*, r.nama_ruangan, k.nama_karyawan, k.divisi 
    FROM t_booking b
    JOIN m_ruangan r ON b.id_ruang = r.id_ruangan
    JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan
    ORDER BY b.tanggal_rapat DESC, b.jam_mulai ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Booking - Smart Meeting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card-custom {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 20px;
            margin-bottom: 20px;
        }
        h2 {
            color: #333;
            border-left: 4px solid #667eea;
            padding-left: 15px;
            margin-bottom: 20px;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
        }
        table {
            border-radius: 15px;
            overflow: hidden;
        }
        thead tr {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pinjam { background: #fef3c7; color: #92400e; }
        .status-selesai { background: #d1fae5; color: #065f46; }
        .status-dibatalkan { background: #fee2e2; color: #991b1b; }
        .time-badge {
            background: #f3f4f6;
            padding: 4px 10px;
            border-radius: 15px;
            font-family: monospace;
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card-custom">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h2>
                <i class="fas fa-calendar-check me-2" style="color: #667eea;"></i>
                Data Booking Ruangan
            </h2>
            <a href="tambah.php" class="btn btn-primary-custom">
                <i class="fas fa-plus me-2"></i> Tambah Booking
            </a>
        </div>

        <div class="table-responsive mt-3">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal & Waktu</th>
                        <th>Ruangan</th>
                        <th>Peminjam</th>
                        <th>Divisi</th>
                        <th>Agenda</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if(mysqli_num_rows($data) > 0):
                    while($row = mysqli_fetch_assoc($data)) :
                        $status_class = 'status-pinjam';
                        if($row['status'] == 'Selesai') $status_class = 'status-selesai';
                        if($row['status'] == 'Dibatalkan') $status_class = 'status-dibatalkan';
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <i class="fas fa-calendar-day me-1" style="color: #667eea;"></i>
                            <?= date('d/m/Y', strtotime($row['tanggal_rapat'])) ?><br>
                            <span class="time-badge">
                                <i class="fas fa-clock me-1"></i>
                                <?= $row['jam_mulai'] ?> - <?= $row['jam_selesai'] ?>
                            </span>
                        </td>
                        <td><i class="fas fa-building me-2" style="color: #10b981;"></i><?= $row['nama_ruangan'] ?></td>
                        <td><i class="fas fa-user me-2" style="color: #3b82f6;"></i><?= $row['nama_karyawan'] ?></td>
                        <td><i class="fas fa-users me-2" style="color: #f59e0b;"></i><?= $row['divisi'] ?></td>
                        <td><?= $row['agenda'] ?></td>
                        <td><span class="status-badge <?= $status_class ?>"><?= $row['status'] ?></span></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_booking'] ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?= $row['id_booking'] ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data booking ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php 
                    endwhile;
                else:
                ?>
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data booking</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include '../../includes/footer.php'; ?>