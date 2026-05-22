<?php
include '../../config/database.php';
include '../../includes/header.php';

if(isset($_POST['simpan'])){

    $nik = $_POST['nik'];
    $nama_karyawan = $_POST['nama_karyawan'];
    $divisi = $_POST['divisi'];

    // VALIDASI NIK DOUBLE
    $cek = mysqli_query($conn,
    "SELECT * FROM m_karyawan
    WHERE nik='$nik'");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <div class='alert alert-danger'>
            NIK sudah digunakan!
        </div>
        ";

    } else {

        mysqli_query($conn,
        "INSERT INTO m_karyawan
        (nik, nama_karyawan, divisi)

        VALUES
        ('$nik',
        '$nama_karyawan',
        '$divisi')
        ");

        echo "
        <script>
            alert('Data berhasil ditambahkan');
            window.location='index.php';
        </script>
        ";
    }
}
?>

<h2 class="mb-4">Tambah Karyawan</h2>

<form method="POST">

    <div class="mb-3">
        <label>NIK</label>

        <input
            type="text"
            name="nik"
            class="form-control"
            required
        >
    </div>

    <div class="mb-3">
        <label>Nama Karyawan</label>

        <input
            type="text"
            name="nama_karyawan"
            class="form-control"
            required
        >
    </div>

    <div class="mb-3">
        <label>Divisi</label>

        <input
            type="text"
            name="divisi"
            class="form-control"
            required
        >
    </div>

    <button
        type="submit"
        name="simpan"
        class="btn btn-primary"
    >
        Simpan
    </button>

    <a href="index.php"
    class="btn btn-secondary">
        Kembali
    </a>

</form>

<?php include '../../includes/footer.php'; ?>