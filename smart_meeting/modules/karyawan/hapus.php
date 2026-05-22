<?php

include '../../config/database.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM m_karyawan
WHERE id_karyawan='$id'");

echo "
<script>
    alert('Data berhasil dihapus');
    window.location='index.php';
</script>
";
?>