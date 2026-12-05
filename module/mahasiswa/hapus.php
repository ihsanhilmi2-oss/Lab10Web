
<?php
require_once __DIR__ . "/../../class/database.php";

// Mengambil ID mahasiswa dari URL
$id = $_GET['id'] ?? 0;

if ($id <= 0) {
    echo "<h2>ID mahasiswa tidak valid!</h2>";
    exit;
}

// Membuat koneksi database
$db = new Database();
$koneksi = $db->getKoneksi();

// Menjalankan query hapus
$stmt = $koneksi->prepare("DELETE FROM mahasiswa WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "<h2>Data mahasiswa berhasil dihapus!</h2>";
    } else {
        echo "<h2>Data mahasiswa tidak ditemukan!</h2>";
    }

    echo '<a href="/lab10_php_oop/mahasiswa/index">Kembali ke Daftar Mahasiswa</a>';
} else {
    echo "<h2>Gagal menghapus data mahasiswa!</h2>";
}

$stmt->close();
$koneksi->close();
?>
