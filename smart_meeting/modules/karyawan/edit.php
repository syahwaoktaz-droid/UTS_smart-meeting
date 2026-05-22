<?php
include '../../config/database.php';
include '../../includes/header.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM m_karyawan
WHERE id_karyawan='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nik = $_POST['nik'];
    $nama_karyawan = $_POST['nama_karyawan'];
    $divisi = $_POST['divisi'];

    // VALIDASI NIK DOUBLE
    $cek = mysqli_query($conn,
    "SELECT * FROM m_karyawan

    WHERE nik='$nik'
    AND id_karyawan != '$id'
    ");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <div class='alert alert-danger'>
            NIK sudah digunakan!
        </div>
        ";

    } else {

        mysqli_query($conn,
        "UPDATE m_karyawan SET

        nik='$nik',
        nama_karyawan='$nama_karyawan',
        divisi='$divisi'

        WHERE id_karyawan='$id'
        ");

        echo "
        <script>
            alert('Data berhasil diupdate');
            window.location='index.php';
        </script>
        ";
    }
}
?>

<h2 class="mb-4">Edit Karyawan</h2>

<form method="POST">

    <div class="mb-3">
        <label>NIK</label>

        <input
            type="text"
            name="nik"
            class="form-control"
            value="<?= $row['nik'] ?>"
            required
        >
    </div>

    <div class="mb-3">
        <label>Nama Karyawan</label>

        <input
            type="text"
            name="nama_karyawan"
            class="form-control"
            value="<?= $row['nama_karyawan'] ?>"
            required
        >
    </div>

    <div class="mb-3">
        <label>Divisi</label>

        <input
            type="text"
            name="divisi"
            class="form-control"
            value="<?= $row['divisi'] ?>"
            required
        >
    </div>

    <button
        type="submit"
        name="update"
        class="btn btn-warning"
    >
        Update
    </button>

    <a href="index.php"
    class="btn btn-secondary">
        Kembali
    </a>

</form>

<?php include '../../includes/footer.php'; ?>