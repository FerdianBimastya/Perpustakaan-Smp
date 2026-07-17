<?php
require 'c:\xampp56\htdocs\perpus_\application\config\database.php';
$conn = mysqli_connect($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

$sql = "SELECT l.anggota_id, l.nama, l.foto, COUNT(DISTINCT p.id_pinjam) as total_pinjam FROM tbl_login l LEFT JOIN tbl_pinjam p ON l.anggota_id = p.anggota_id WHERE l.level = 'Anggota' GROUP BY l.anggota_id, l.nama, l.foto ORDER BY total_pinjam DESC LIMIT 3";
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo "Error: " . mysqli_error($conn) . "\n";
} else {
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    print_r($rows);
}
?>
