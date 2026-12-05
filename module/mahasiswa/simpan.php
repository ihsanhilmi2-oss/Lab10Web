
<?php
require_once __DIR__ . "/../../class/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["pass"] ?? "";
    $tanggal_lahir = $_POST["tanggal_lahir"] ?? "";
    $jenis_kelamin = $_POST["jenis_kelamin"] ?? "";
    $agama = $_POST["agama"] ?? "";
    $hobi = isset($_POST["hobi"]) ? implode(", ", $_POST["hobi"]) : "";
    $alamat = $_POST["alamat"] ?? "";

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $db = new Database();
    $koneksi = $db->getKoneksi();

    $stmt = $koneksi->prepare(
        "INSERT INTO mahasiswa
        (nama, email, password, tanggal_lahir, jenis_kelamin, agama, hobi, alamat)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssssss",
        $nama,
        $email,
        $password_hash,
        $tanggal_lahir,
        $jenis_kelamin,
        $agama,
        $hobi,
        $alamat
    );

    if ($stmt->execute()) {
        echo "<h2>Data mahasiswa berhasil disimpan!</h2>";
        echo '<a href="/lab10_php_oop/mahasiswa/index">Lihat Data Mahasiswa</a>';
    } else {
        echo "<p>Gagal menyimpan data: " .
             htmlspecialchars($stmt->error) . "</p>";
    }

    $stmt->close();
    $koneksi->close();

} else {
    echo "<h2>Akses tidak valid!</h2>";
}
?>
