<?php
include '../../config/database.php';
include '../../includes/header.php';

$id = $_GET['id'];

/*
|--------------------------------------------------------------------------
| AMBIL DATA BOOKING
|--------------------------------------------------------------------------
*/

$data = mysqli_query($conn,

"SELECT
    t_booking.*,
    m_karyawan.nama_karyawan

FROM t_booking

JOIN m_karyawan
ON t_booking.id_karyawan = m_karyawan.id_karyawan

WHERE id_booking='$id'
");

$row = mysqli_fetch_assoc($data);

/*
|--------------------------------------------------------------------------
| PROSES HAPUS
|--------------------------------------------------------------------------
*/

if(isset($_POST['hapus'])){

    $kode = $_POST['kode'];

    /*
    |--------------------------------------------------------------------------
    | VALIDASI KODE
    |--------------------------------------------------------------------------
    */

    if($kode == "HAPUS"){

        /*
        |--------------------------------------------------------------------------
        | HAPUS BOOKING
        |--------------------------------------------------------------------------
        */

        mysqli_query($conn,

        "DELETE FROM t_booking
        WHERE id_booking='$id'
        ");

        /*
        |--------------------------------------------------------------------------
        | INSERT LOG
        |--------------------------------------------------------------------------
        */

        $keterangan =

        "Booking agenda ".$row['agenda']."
        dihapus oleh ".$row['nama_karyawan']."

        pada ".date('Y-m-d H:i:s');

        mysqli_query($conn,

        "INSERT INTO t_log_aktivitas
        (keterangan)

        VALUES
        ('$keterangan')
        ");

        echo "
        <script>
            alert('Booking berhasil dihapus');
            window.location='index.php';
        </script>
        ";

    } else {

        echo "
        <div class='alert alert-danger'>

        Kode harus HAPUS

        </div>
        ";
    }
}
?>

<h2 class="mb-4">Hapus Booking</h2>

<div class="alert alert-warning">

    Ketik:
    <b>HAPUS</b>

    untuk menghapus booking ini.

</div>

<form method="POST">

    <div class="mb-3">

        <label>Kode Konfirmasi</label>

        <input
            type="text"
            name="kode"
            class="form-control"
            required
        >

    </div>

    <button
        type="submit"
        name="hapus"
        class="btn btn-danger"
    >
        Hapus Booking
    </button>

    <a href="index.php"
    class="btn btn-secondary">
        Kembali
    </a>

</form>

<?php include '../../includes/footer.php'; ?>