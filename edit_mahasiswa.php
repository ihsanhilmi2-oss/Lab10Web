
<?php
require_once __DIR__ . "/class/database.php";

$db = new Database();
$koneksi = $db->getKoneksi();

// Mengambil ID dari URL
$id = $_GET['id'] ?? 0;

// Mengambil data mahasiswa berdasarkan ID
$stmt = $koneksi->prepare(
    "SELECT * FROM mahasiswa WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Data mahasiswa tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form action="update_mahasiswa.php" method="POST">

    <input type="hidden" name="id"
           value="<?= htmlspecialchars($data['id']) ?>">

    Nama Lengkap:<br>
    <input type="text" name="nama"
           value="<?= htmlspecialchars($data['nama']) ?>" required>
    <br><br>

    Email:<br>
    <input type="email" name="email"
           value="<?= htmlspecialchars($data['email']) ?>" required>
    <br><br>

    Tanggal Lahir:<br>
    <input type="date" name="tanggal_lahir"
           value="<?= htmlspecialchars($data['tanggal_lahir'] ?? '') ?>">
    <br><br>

    Jenis Kelamin:<br>
    <input type="radio" name="jenis_kelamin" value="L"
        <?= $data['jenis_kelamin'] == 'L' ? 'checked' : '' ?>>
    Laki-laki

    <input type="radio" name="jenis_kelamin" value="P"
        <?= $data['jenis_kelamin'] == 'P' ? 'checked' : '' ?>>
    Perempuan
    <br><br>

    Agama:<br>
    <select name="agama">
        <?php
        $agamaList = ["Islam", "Katolik", "Hindu", "Buddha"];
        foreach ($agamaList as $agama) {
            $selected = ($data['agama'] == $agama) ? 'selected' : '';
            echo "<option value='$agama' $selected>$agama</option>";
        }
        ?>
    </select>
    <br><br>

    Hobi:<br>
    <?php
    $hobiList = ["Membaca", "Coding", "Traveling"];
    $hobiTerpilih = explode(", ", $data['hobi'] ?? '');

    foreach ($hobiList as $hobi) {
        $checked = in_array($hobi, $hobiTerpilih) ? 'checked' : '';
        echo "<label>";
        echo "<input type='checkbox' name='hobi[]' value='$hobi' $checked>";
        echo $hobi;
        echo "</label> ";
    }
    ?>
    <br><br>

    Alamat Lengkap:<br>
    <textarea name="alamat" rows="4" cols="30"><?= htmlspecialchars($data['alamat'] ?? '') ?></textarea>
    <br><br>

    <button type="submit">Update Data</button>

</form>

<br>
<a href="edit_mahasiswa.php?id=<?= $row['id'] ?>"class="btn btn-edit">Edit</a>
</body>
</html>

<?php
$stmt->close();
$koneksi->close();
?>
