
<?php
require_once __DIR__ . "/class/database.php";

$db = new Database();
$koneksi = $db->getKoneksi();

$id = $_GET['id'] ?? 0;

$sql = "DELETE FROM mahasiswa WHERE id = ?";
$stmt = $koneksi->prepare($sql);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<h2>Data Mahasiswa Berhasil Dihapus!</h2>";
    echo "<a href='data_mahasiswa.php'>Kembali ke Data Mahasiswa</a>";
} else {
    echo "Gagal menghapus data: " .
         htmlspecialchars($stmt->error);
}

$stmt->close();
$koneksi->close();
?>
