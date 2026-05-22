<?php
include 'config/database.php';
include 'includes/header.php';

$data = mysqli_query($conn, "SELECT * FROM t_log_aktivitas ORDER BY id_log DESC");
?>

<style>
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.card-custom {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
h2 {
    color: black;
    border-left: 4px solid #667eea;
    padding-left: 15px;
    margin-bottom: 20px;
}
table {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    width: 100%;
    border-collapse: collapse;
}
thead tr {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}
tbody tr:hover {
    background: #f8f9fa;
}
</style>

<div class="container mt-4">
    <div class="card-custom">
        <h2>
            <i class="fas fa-history me-2" style="color: #667eea;"></i>
            Log Aktivitas
        </h2>
        
        <table class="table table-bordered">
            <thead>
                <tr><th>No</th><th>Keterangan</th><th>Waktu</th></tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                while($row = mysqli_fetch_assoc($data)): 
                    // Cek apakah kolom created_at ada, jika tidak pakai tanggal sekarang
                    $waktu = isset($row['created_at']) ? date('d/m/Y H:i:s', strtotime($row['created_at'])) : '-';
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['keterangan'] ?></td>
                    <td><?= $waktu ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<?php include 'includes/footer.php'; ?>