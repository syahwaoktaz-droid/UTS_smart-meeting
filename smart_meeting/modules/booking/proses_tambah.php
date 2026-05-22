<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../config/database.php';

// Ambil data dari form
$id_karyawan = $_POST['id_karyawan'];
$id_ruang = $_POST['id_ruang'];
$tanggal_rapat = $_POST['tanggal_rapat'];
$jam_mulai = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];
$agenda = $_POST['agenda'];

$error_message = "";

// ========== VALIDASI 1: Jam tidak terbalik ==========
if ($jam_mulai >= $jam_selesai) {
    $error_message = "Jam Selesai harus lebih besar dari Jam Mulai!";
    echo "<script>alert('$error_message'); window.location.href='tambah.php';</script>";
    exit;
}

// ========== VALIDASI 2: Cek bentrok ruangan ==========
$sql_cek = "
    SELECT b.*, k.divisi, k.nama_karyawan 
    FROM t_booking b
    JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan
    WHERE b.id_ruang = '$id_ruang' 
    AND b.tanggal_rapat = '$tanggal_rapat'
    AND b.status = 'Pinjam'
    AND (
        ('$jam_mulai' < b.jam_selesai AND '$jam_selesai' > b.jam_mulai)
    )
";

$cek_bentrok = mysqli_query($conn, $sql_cek);

if (!$cek_bentrok) {
    die("Query Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($cek_bentrok) > 0) {
    $conflict = mysqli_fetch_assoc($cek_bentrok);
    $error_message = "Maaf, ruangan sudah digunakan oleh Divisi " . $conflict['divisi'] . " untuk agenda \"" . $conflict['agenda'] . "\"!";
    echo "<script>alert('$error_message'); window.location.href='tambah.php';</script>";
    exit;
}

// ========== VALIDASI 3: Cek double booking karyawan ==========
$sql_cek2 = "
    SELECT * FROM t_booking 
    WHERE id_karyawan = '$id_karyawan' 
    AND tanggal_rapat = '$tanggal_rapat'
    AND status = 'Pinjam'
    AND (
        ('$jam_mulai' < jam_selesai AND '$jam_selesai' > jam_mulai)
    )
";

$cek_double = mysqli_query($conn, $sql_cek2);

if (mysqli_num_rows($cek_double) > 0) {
    $error_message = "Anda sudah memiliki jadwal meeting di waktu yang sama! Tidak bisa double booking.";
    echo "<script>alert('$error_message'); window.location.href='tambah.php';</script>";
    exit;
}

// ========== VALIDASI 4: Cek booking untuk waktu yang sudah lewat ==========
if ($tanggal_rapat == date('Y-m-d') && $jam_mulai < date('H:i:s')) {
    $error_message = "Tidak bisa booking untuk jam yang sudah lewat!";
    echo "<script>alert('$error_message'); window.location.href='tambah.php';</script>";
    exit;
}

// ========== Jika semua validasi lolos, simpan data ==========
$sql_insert = "INSERT INTO t_booking (id_karyawan, id_ruang, tanggal_rapat, jam_mulai, jam_selesai, agenda, status) 
               VALUES ('$id_karyawan', '$id_ruang', '$tanggal_rapat', '$jam_mulai', '$jam_selesai', '$agenda', 'Pinjam')";

$result = mysqli_query($conn, $sql_insert);

if ($result) {
    // Ambil nama untuk log
    $karyawan_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_karyawan FROM m_karyawan WHERE id_karyawan = '$id_karyawan'"));
    $ruangan_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_ruangan FROM m_ruangan WHERE id_ruangan = '$id_ruang'"));
    
    // Insert log
    $log_text = "Booking baru - " . $karyawan_data['nama_karyawan'] . " meminjam " . $ruangan_data['nama_ruangan'] . " tanggal $tanggal_rapat jam $jam_mulai-$jam_selesai";
    mysqli_query($conn, "INSERT INTO t_log_aktivitas (keterangan) VALUES ('$log_text')");
    
    echo "<script>alert('✅ Booking berhasil ditambahkan!'); window.location.href='index.php';</script>";
} else {
    $error_message = "Gagal menyimpan: " . mysqli_error($conn);
    echo "<script>alert('❌ $error_message'); window.location.href='tambah.php';</script>";
}
?>