<?php
include '../../config/database.php';
include '../../includes/header.php';

if(isset($_POST['simpan'])){

    $nama_ruangan = $_POST['nama_ruangan'];
    $kapasitas = $_POST['kapasitas'];
    $fasilitas = $_POST['fasilitas'];

    // ========== VALIDASI KAPASITAS MAKSIMAL 10 ==========
    if($kapasitas > 10){
        echo "
        <div class='alert alert-danger alert-dismissible fade show' role='alert'>
            <strong>⚠️ PERINGATAN!</strong> Kapasitas ruangan tidak boleh lebih dari 10 orang!<br>
            <small>Anda memasukkan: <strong>$kapasitas orang</strong>. Maksimal adalah <strong>10 orang</strong>.</small>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>
        ";
    } 
    // ========== VALIDASI KAPASITAS MINIMAL 1 ==========
    elseif($kapasitas < 1){
        echo "
        <div class='alert alert-danger alert-dismissible fade show' role='alert'>
            <strong>⚠️ PERINGATAN!</strong> Kapasitas ruangan minimal 1 orang!<br>
            <small>Anda memasukkan: <strong>$kapasitas orang</strong>.</small>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>
        ";
    }
    // ========== VALIDASI DOUBLE NAMA RUANGAN ==========
    else {
        $cek = mysqli_query($conn,
        "SELECT * FROM m_ruangan
        WHERE nama_ruangan='$nama_ruangan'");

        if(mysqli_num_rows($cek) > 0){
            echo "
            <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <strong>⚠️ PERINGATAN!</strong> Nama ruangan '$nama_ruangan' sudah ada!<br>
                <small>Gunakan nama ruangan yang berbeda.</small>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
            ";
        } else {
            mysqli_query($conn,
            "INSERT INTO m_ruangan
            (nama_ruangan, kapasitas, fasilitas)

            VALUES
            ('$nama_ruangan',
            '$kapasitas',
            '$fasilitas')
            ");

            // Insert ke log aktivitas
            $log = "Tambah ruangan baru - Nama: $nama_ruangan, Kapasitas: $kapasitas orang";
            mysqli_query($conn, "INSERT INTO t_log_aktivitas (keterangan) VALUES ('$log')");

            echo "
            <script>
                alert('✅ Data berhasil ditambahkan!');
                window.location='index.php';
            </script>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Ruangan</title>
    <style>
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .warning-note {
            background-color: #fff3cd;
            color: #856404;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">🏢 Tambah Ruangan Meeting</h4>
        </div>
        <div class="card-body">
            
            <!-- Peringatan Aturan Kapasitas -->
            <div class="warning-note">
                <strong>📌 PERATURAN:</strong> Kapasitas ruangan <strong class="text-danger">MAKSIMAL 10 ORANG</strong>!<br>
                <small>Silakan masukkan kapasitas antara 1 - 10 orang.</small>
            </div>

            <h2 class="mb-4">Tambah Ruangan</h2>

            <form method="POST" id="formRuangan">
                <div class="mb-3">
                    <label class="form-label">📛 Nama Ruangan</label>
                    <input
                        type="text"
                        name="nama_ruangan"
                        class="form-control"
                        required
                        placeholder="Contoh: Meeting Room A, Ruang Rapat Utama"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">👥 Kapasitas <span class="text-danger">(Maksimal 10 orang)</span></label>
                    <input
                        type="number"
                        name="kapasitas"
                        id="kapasitas"
                        class="form-control"
                        required
                        min="1"
                        max="10"
                        value="5"
                        oninput="validateKapasitas(this)"
                    >
                    <small class="text-muted">Masukkan angka antara 1 - 10</small>
                    <div id="kapasitasWarning" style="color: #dc3545; font-size: 13px; margin-top: 5px; display: none;">
                        ⚠️ Kapasitas tidak boleh lebih dari 10 orang!
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">📋 Fasilitas</label>
                    <textarea
                        name="fasilitas"
                        class="form-control"
                        rows="4"
                        placeholder="Contoh:&#10;- Proyektor&#10;- TV 42 inch&#10;- Whiteboard&#10;- AC&#10;- Kursi 10 buah"
                    ></textarea>
                    <small class="text-muted">Pisahkan setiap fasilitas dengan tanda strip (-)</small>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    💾 Simpan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    ↩️ Kembali
                </a>
            </form>
        </div>
    </div>
</div>

<script>
// Validasi kapasitas saat input
function validateKapasitas(input) {
    let value = parseInt(input.value);
    const warning = document.getElementById('kapasitasWarning');
    
    if (value > 10) {
        input.value = 10;
        warning.style.display = 'block';
        alert('⚠️ PERINGATAN! Kapasitas ruangan tidak boleh lebih dari 10 orang!');
    } else if (value < 1) {
        input.value = 1;
        warning.style.display = 'none';
    } else {
        warning.style.display = 'none';
    }
}

// Validasi sebelum submit
document.getElementById('formRuangan').addEventListener('submit', function(e) {
    const kapasitas = parseInt(document.getElementById('kapasitas').value);
    
    if (kapasitas > 10) {
        e.preventDefault();
        alert('⚠️ PERINGATAN! Kapasitas ruangan tidak boleh lebih dari 10 orang!');
        return false;
    }
    
    if (kapasitas < 1) {
        e.preventDefault();
        alert('⚠️ PERINGATAN! Kapasitas ruangan minimal 1 orang!');
        return false;
    }
});
</script>

<?php include '../../includes/footer.php'; ?>