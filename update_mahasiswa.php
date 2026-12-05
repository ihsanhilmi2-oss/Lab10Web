
<?php
require_once __DIR__ . "/class/database.php";

$db = new Database();
$koneksi = $db->getKoneksi();

$id = $_POST["id"] ?? 0;

$nama = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$tanggal = $_POST["tanggal_lahir"] ?? "";
$jenis = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$hobi = $_POST["hobi"] ?? [];
$alamat = $_POST["alamat"] ?? "";

$hobi = implode(", ", $hobi);

$sql = "UPDATE mahasiswa SET
        nama = ?,
        email = ?,
        tanggal_lahir = ?,
        jenis_kelamin = ?,
        agama = ?,
        hobi = ?,
        alamat = ?
        WHERE id = ?";

$stmt = $koneksi->prepare($sql);

$stmt->bind_param(
    "sssssssi",
    $nama,
    $email,
    $tanggal,
    $jenis,
    $agama,
    $hobi,
    $alamat,
    $id
);

if ($stmt->execute()) {
    echo "<h2>Data Mahasiswa Berhasil Diupdate!</h2>";
    echo "<a href='data_mahasiswa.php'>Kembali ke Data Mahasiswa</a>";
} else {
    echo "Gagal update: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$koneksi->close();
?>
