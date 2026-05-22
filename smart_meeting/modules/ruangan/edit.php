<?php
include '../../config/database.php';
include '../../includes/header.php';

$id = $_GET['id'];
$ruangan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM m_ruangan WHERE id_ruangan = '$id'"));

if (!$ruangan) {
    header("Location: index.php");
    exit;
}

if(isset($_POST['update'])){

    $nama_ruangan = $_POST['nama_ruangan'];
    $kapasitas = $_POST['kapasitas'];
    $fasilitas = $_POST['fasilitas'];

    // ========== VALIDASI KAPASITAS MAKSIMAL 10 ==========
    if($kapasitas > 10){
        echo "
        <div class='alert alert-danger'>
            <strong>⚠️ PERINGATAN!</strong> Kapasitas ruangan tidak boleh lebih dari 10 orang!<br>
            <small>Anda memasukkan: <strong>$kapasitas orang</strong>. Maksimal adalah <strong>10 orang</strong>.</small>
        </div>
        ";
    } 
    elseif($kapasitas < 1){
        echo "
        <div class='alert alert-danger'>
            <strong>⚠️ PERINGATAN!</strong> Kapasitas ruangan minimal 1 orang!
        </div>
        ";
    }
    else {
        $cek = mysqli_query($conn,
        "SELECT * FROM m_ruangan 
        WHERE nama_ruangan='$nama_ruangan' 
        AND id_ruangan != '$id'");

        if(mysqli_num_rows($cek) > 0){
            echo "
            <div class='alert alert-danger'>
                <strong>⚠️ PERINGATAN!</strong> Nama ruangan '$nama_ruangan' sudah digunakan ruangan lain!
            </div>
            ";
        } else {
            mysqli_query($conn,
            "UPDATE m_ruangan SET
            nama_ruangan='$nama_ruangan',
            kapasitas='$kapasitas',
            fasilitas='$fasilitas'
            WHERE id_ruangan='$id'
            ");

            $log = "Edit ruangan - ID: $id, Nama: $nama_ruangan, Kapasitas baru: $kapasitas orang";
            mysqli_query($conn, "INSERT INTO t_log_aktivitas (keterangan) VALUES ('$log')");

            echo "
            <script>
                alert('✅ Data berhasil diupdate!');
                window.location='index.php';
            </script>
            ";
        }
    }
}
?>

<h2 class="mb-4">Edit Ruangan</h2>

<div class="alert alert-warning">
    <strong>📌 PERATURAN:</strong> Kapasitas ruangan <strong>MAKSIMAL 10 ORANG</strong>!
</div>

<form method="POST">
    <div class="mb-3">
        <label>Nama Ruangan</label>
        <input type="text" name="nama_ruangan" class="form-control" 
               value="<?= htmlspecialchars($ruangan['nama_ruangan']) ?>" required>
    </div>

    <div class="mb-3">
        <label>Kapasitas <span class="text-danger">(Maksimal 10 orang)</span></label>
        <input type="number" 
               name="kapasitas" 
               id="kapasitas"
               class="form-control" 
               required 
               min="1" 
               max="10"
               value="<?= $ruangan['kapasitas'] ?>"
               oninput="validateKapasitas(this)">
        <div id="kapasitasWarning" style="color: #dc3545; font-size: 13px; display: none;">
            ⚠️ Kapasitas tidak boleh lebih dari 10 orang!
        </div>
    </div>

    <div class="mb-3">
        <label>Fasilitas</label>
        <textarea name="fasilitas" class="form-control" rows="4"><?= htmlspecialchars($ruangan['fasilitas']) ?></textarea>
    </div>

    <button type="submit" name="update" class="btn btn-primary">
        Update
    </button>

    <a href="index.php" class="btn btn-secondary">
        Kembali
    </a>
</form>

<script>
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
</script>

<?php include '../../includes/footer.php'; ?>