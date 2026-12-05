
<?php

require_once __DIR__ . "/class/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengambil data dari form
    $nama = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["pass"] ?? $_POST["password"] ?? "";
    $tanggal = $_POST["tanggal_lahir"] ?? null;
    $jenis = $_POST["jenis_kelamin"] ?? "";
    $agama = $_POST["agama"] ?? "";
    $hobi = $_POST["hobi"] ?? [];
    $alamat = $_POST["alamat"] ?? "";

    // Menggabungkan pilihan hobi
    $hobi = implode(", ", $hobi);

    // Mengenkripsi password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Membuat koneksi database
    $db = new Database();
    $koneksi = $db->getKoneksi();

    // Menyiapkan query INSERT
    $sql = "INSERT INTO mahasiswa
            (nama, email, password, tanggal_lahir,
             jenis_kelamin, agama, hobi, alamat)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $koneksi->prepare($sql);

    $stmt->bind_param(
        "ssssssss",
        $nama,
        $email,
        $passwordHash,
        $tanggal,
        $jenis,
        $agama,
        $hobi,
        $alamat
    );

    // Menyimpan data
    if ($stmt->execute()) {

        echo "<h2>Data Mahasiswa Berhasil Disimpan!</h2>";

        echo "Nama: " . htmlspecialchars($nama) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Tanggal Lahir: " . htmlspecialchars($tanggal ?? "") . "<br>";
        echo "Jenis Kelamin: " . htmlspecialchars($jenis) . "<br>";
        echo "Agama: " . htmlspecialchars($agama) . "<br>";
        echo "Hobi: " . htmlspecialchars($hobi) . "<br>";
        echo "Alamat: " . htmlspecialchars($alamat) . "<br>";

        echo "<br><a href='form_input.php'>Kembali ke Form</a>";

    } else {
        echo "Gagal menyimpan data: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
    $koneksi->close();

} else {
    echo "Akses tidak valid.";
}

?>
