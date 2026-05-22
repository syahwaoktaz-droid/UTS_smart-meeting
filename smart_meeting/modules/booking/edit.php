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
    m_karyawan.divisi,
    m_karyawan.nama_karyawan,
    m_ruangan.nama_ruangan
FROM t_booking
JOIN m_karyawan ON t_booking.id_karyawan = m_karyawan.id_karyawan
JOIN m_ruangan ON t_booking.id_ruang = m_ruangan.id_ruangan
WHERE t_booking.id_booking='$id'");

$row = mysqli_fetch_assoc($data);

if(!$row){
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php';</script>";
    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA DROPDOWN
|--------------------------------------------------------------------------
*/

$ruangan = mysqli_query($conn,
"SELECT * FROM m_ruangan");

$karyawan = mysqli_query($conn,
"SELECT * FROM m_karyawan");

/*
|--------------------------------------------------------------------------
| UPDATE BOOKING
|--------------------------------------------------------------------------
*/

if(isset($_POST['update'])){

    $id_karyawan = $_POST['id_karyawan'];
    $id_ruangan = $_POST['id_ruangan'];

    $tanggal_rapat = $_POST['tanggal_rapat'];

    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    $agenda = $_POST['agenda'];
    $status = $_POST['status'];

    /*
    |--------------------------------------------------------------------------
    | VALIDASI JAM
    |--------------------------------------------------------------------------
    */

    if($jam_mulai >= $jam_selesai){

        echo "
        <div class='alert alert-danger'>
            ❌ Jam Selesai harus lebih besar dari Jam Mulai!
        </div>
        ";

    } else {

        /*
        |--------------------------------------------------------------------------
        | VALIDASI BENTROK RUANGAN
        |--------------------------------------------------------------------------
        */

        $cek_ruangan = mysqli_query($conn,

        "SELECT
            t_booking.*,
            m_karyawan.divisi,
            m_karyawan.nama_karyawan

        FROM t_booking

        JOIN m_karyawan
        ON t_booking.id_karyawan = m_karyawan.id_karyawan

        WHERE
        t_booking.id_ruang = '$id_ruangan'

        AND
        t_booking.tanggal_rapat = '$tanggal_rapat'

        AND
        t_booking.id_booking != '$id'

        AND t_booking.status = 'Pinjam'

        AND (

            ('$jam_mulai' < t_booking.jam_selesai 
            AND '$jam_selesai' > t_booking.jam_mulai)

        )
        ");

        if(mysqli_num_rows($cek_ruangan) > 0){

            $bentrok = mysqli_fetch_assoc($cek_ruangan);

            echo "
            <div class='alert alert-danger'>

            ❌ Maaf, ruangan sudah digunakan
            oleh divisi <b>" . $bentrok['divisi'] . "</b>
            untuk agenda <b>\"" . $bentrok['agenda'] . "\"</b>

            </div>
            ";

        } else {

            /*
            |--------------------------------------------------------------------------
            | CEK DOUBLE BOOKING KARYAWAN
            |--------------------------------------------------------------------------
            */

            $cek_double = mysqli_query($conn,

            "SELECT * FROM t_booking

            WHERE id_karyawan = '$id_karyawan'

            AND tanggal_rapat = '$tanggal_rapat'

            AND id_booking != '$id'

            AND status = 'Pinjam'

            AND (

                ('$jam_mulai' < jam_selesai 
                AND '$jam_selesai' > jam_mulai)

            )
            ");

            if(mysqli_num_rows($cek_double) > 0){

                echo "
                <div class='alert alert-danger'>
                    ❌ Anda sudah memiliki jadwal meeting di waktu yang sama! Tidak bisa double booking.
                </div>
                ";

            } else {

                /*
                |--------------------------------------------------------------------------
                | UPDATE DATA
                |--------------------------------------------------------------------------
                */

                mysqli_query($conn,

                "UPDATE t_booking SET

                id_karyawan='$id_karyawan',
                id_ruang='$id_ruangan',
                tanggal_rapat='$tanggal_rapat',
                jam_mulai='$jam_mulai',
                jam_selesai='$jam_selesai',
                agenda='$agenda',
                status='$status'

                WHERE id_booking='$id'
                ");

                // Insert ke log aktivitas
                $log_text = "Edit booking ID $id - Tanggal: $tanggal_rapat, Jam: $jam_mulai-$jam_selesai";
                mysqli_query($conn, "INSERT INTO t_log_aktivitas (keterangan) VALUES ('$log_text')");

                echo "
                <script>
                    alert('✅ Booking berhasil diupdate!');
                    window.location='index.php';
                </script>
                ";
            }
        }
    }
}
?>

<h2 class="mb-4">Edit Booking</h2>

<form method="POST">

    <div class="mb-3">
        <label>Nama Ruangan</label>

        <select
            name="id_ruangan"
            class="form-control"
            required
        >

        <?php while($r = mysqli_fetch_assoc($ruangan)) : ?>

            <option
                value="<?= $r['id_ruangan'] ?>"

                <?= ($r['id_ruangan']
                == $row['id_ruang'])
                ? 'selected' : '' ?>
            >

                <?= $r['nama_ruangan'] ?> (Kapasitas: <?= $r['kapasitas'] ?> org)

            </option>

        <?php endwhile; ?>

        </select>
    </div>

    <div class="mb-3">
        <label>Nama Karyawan</label>

        <select
            name="id_karyawan"
            id="id_karyawan"
            class="form-control"
            required
            onchange="autoFillDivisi()"
        >

        <?php while($k = mysqli_fetch_assoc($karyawan)) : ?>

            <option
                value="<?= $k['id_karyawan'] ?>"
                data-divisi="<?= $k['divisi'] ?>"

                <?= ($k['id_karyawan']
                == $row['id_karyawan'])
                ? 'selected' : '' ?>
            >

                <?= $k['nama_karyawan'] ?> (<?= $k['nik'] ?>)

            </option>

        <?php endwhile; ?>

        </select>
    </div>

    <!-- Field Divisi (DISABLED, auto fill dari pilihan karyawan) -->
    <div class="mb-3">
        <label>Divisi</label>
        <input type="text" id="divisi" class="form-control" disabled value="<?= $row['divisi'] ?? '' ?>">
    </div>

    <div class="mb-3">
        <label>Tanggal</label>

        <input
            type="date"
            name="tanggal_rapat"
            class="form-control"

            value="<?= $row['tanggal_rapat'] ?>"

            required
        >
    </div>

    <div class="mb-3">
        <label>Jam Mulai</label>

        <input
            type="time"
            name="jam_mulai"
            id="jam_mulai"
            class="form-control"

            value="<?= $row['jam_mulai'] ?>"

            required
        >
    </div>

    <div class="mb-3">
        <label>Jam Selesai</label>

        <input
            type="time"
            name="jam_selesai"
            id="jam_selesai"
            class="form-control"

            value="<?= $row['jam_selesai'] ?>"

            required
        >
    </div>

    <div class="mb-3">
        <label>Agenda</label>

        <textarea
            name="agenda"
            class="form-control"
            rows="3"
            required
        ><?= $row['agenda'] ?></textarea>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="Pinjam" <?= ($row['status'] ?? 'Pinjam') == 'Pinjam' ? 'selected' : '' ?>>Pinjam</option>
            <option value="Selesai" <?= ($row['status'] ?? '') == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            <option value="Dibatalkan" <?= ($row['status'] ?? '') == 'Dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
        </select>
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

<script>
// Auto fill divisi
function autoFillDivisi() {
    const select = document.getElementById('id_karyawan');
    const selectedOption = select.options[select.selectedIndex];
    const divisi = selectedOption.getAttribute('data-divisi');
    document.getElementById('divisi').value = divisi || '';
}

// Validasi jam
document.querySelector('form').addEventListener('submit', function(e) {
    const mulai = document.getElementById('jam_mulai').value;
    const selesai = document.getElementById('jam_selesai').value;
    
    if (mulai && selesai && mulai >= selesai) {
        e.preventDefault();
        alert('⚠️ Jam Selesai harus lebih besar dari Jam Mulai!');
    }
});

// Trigger auto fill pertama kali
document.addEventListener('DOMContentLoaded', function() {
    autoFillDivisi();
});
</script>

<?php include '../../includes/footer.php'; ?>