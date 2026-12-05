
<?php
require_once __DIR__ . "/../../class/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST['id'] ?? 0;
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tanggal = $_POST['tanggal_lahir'] ?? null;
    $jenis = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $hobi = $_POST['hobi'] ?? [];
    $alamat = trim($_POST['alamat'] ?? '');

    $hobi = implode(", ", $hobi);

    $db = new Database();
    $koneksi = $db->getKoneksi();

    $sql = "UPDATE mahasiswa SET
            nama = ?, email = ?, tanggal_lahir = ?,
            jenis_kelamin = ?, agama = ?, hobi = ?, alamat = ?
            WHERE id = ?";

    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param(
        "sssssssi",
        $nama, $email, $tanggal, $jenis,
        $agama, $hobi, $alamat, $id
    );

    if ($stmt->execute()) {
        echo "<h2>Data Mahasiswa Berhasil Diupdate!</h2>";
        echo '<a href="/lab10_php_oop/mahasiswa/index">Kembali ke Daftar Mahasiswa</a>';
    } else {
        echo "Gagal mengupdate data.";
    }

    $stmt->close();
    $koneksi->close();

} else {
    echo "Akses tidak valid.";
}
?>
