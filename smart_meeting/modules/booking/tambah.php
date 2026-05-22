<?php
include '../../config/database.php';
include '../../includes/header.php';

$karyawan = mysqli_query($conn, "SELECT * FROM m_karyawan ORDER BY nama_karyawan");
$ruangan = mysqli_query($conn, "SELECT * FROM m_ruangan ORDER BY nama_ruangan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card-custom {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            margin-top: 30px;
        }
        h2 {
            color: black;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card-custom">
                <h2>
                    <i class="fas fa-calendar-plus me-2" style="color: #667eea;"></i>
                    Tambah Booking Ruangan
                </h2>
                
                <form method="POST" action="proses_tambah.php" id="bookingForm">
                    <!-- Nama Peminjam -->
                    <div class="mb-3">
                        <label class="form-label">👤 Nama Peminjam</label>
                        <select name="id_karyawan" id="id_karyawan" class="form-select" required onchange="autoFillDivisi()">
                            <option value="">-- Pilih Karyawan --</option>
                            <?php while($k = mysqli_fetch_assoc($karyawan)): ?>
                                <option value="<?= $k['id_karyawan'] ?>" data-divisi="<?= $k['divisi'] ?>">
                                    <?= $k['nama_karyawan'] ?> (<?= $k['nik'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <!-- Divisi (DISABLED, auto fill) -->
                    <div class="mb-3">
                        <label class="form-label">🏢 Divisi</label>
                        <input type="text" id="divisi" class="form-control" disabled placeholder="Akan terisi otomatis">
                    </div>
                    
                    <!-- Nama Ruangan -->
                    <div class="mb-3">
                        <label class="form-label">🏠 Nama Ruangan</label>
                        <select name="id_ruang" id="id_ruang" class="form-select" required>
                            <option value="">-- Pilih Ruangan --</option>
                            <?php while($r = mysqli_fetch_assoc($ruangan)): ?>
                                <option value="<?= $r['id_ruangan'] ?>">
                                    <?= $r['nama_ruangan'] ?> (Kapasitas: <?= $r['kapasitas'] ?> orang)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <!-- Tanggal Rapat -->
                    <div class="mb-3">
                        <label class="form-label">📅 Tanggal Rapat</label>
                        <input type="date" name="tanggal_rapat" id="tanggal_rapat" class="form-control" required>
                    </div>
                    
                    <!-- Jam Mulai & Jam Selesai -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">⏰ Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">⏰ Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" required>
                        </div>
                    </div>
                    
                    <!-- Agenda -->
                    <div class="mb-3">
                        <label class="form-label">📝 Agenda</label>
                        <textarea name="agenda" class="form-control" rows="3" required placeholder="Contoh: Daily Standup Meeting, Rapat Evaluasi..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i> Simpan Booking
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                </form>
                
                <div class="alert alert-info mt-3">
                    <strong>ℹ️ Informasi:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Satu karyawan tidak bisa double booking di waktu yang sama</li>
                        <li>Satu ruangan tidak bisa dipinjam dua pihak di waktu yang sama</li>
                        <li>Jam mulai harus lebih awal dari jam selesai</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto fill divisi ketika karyawan dipilih
function autoFillDivisi() {
    const select = document.getElementById('id_karyawan');
    const selectedOption = select.options[select.selectedIndex];
    const divisi = selectedOption.getAttribute('data-divisi');
    document.getElementById('divisi').value = divisi || '';
}

// Validasi jam tidak terbalik sebelum submit
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    const mulai = document.getElementById('jam_mulai').value;
    const selesai = document.getElementById('jam_selesai').value;
    
    if (mulai && selesai && mulai >= selesai) {
        e.preventDefault();
        alert('⚠️ Jam Selesai harus lebih besar dari Jam Mulai!');
        return false;
    }
});

// Set default tanggal ke hari ini
document.getElementById('tanggal_rapat').value = new Date().toISOString().split('T')[0];
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<?php include '../../includes/footer.php'; ?>