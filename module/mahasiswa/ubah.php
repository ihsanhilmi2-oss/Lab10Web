
<?php
require_once __DIR__ . "/../../class/database.php";

$db = new Database();
$koneksi = $db->getKoneksi();

$id = $_GET['id'] ?? 0;

$stmt = $koneksi->prepare(
    "SELECT * FROM mahasiswa WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<p>Data mahasiswa tidak ditemukan.</p>";
    return;
}

$agamaList = ["Islam", "Kristen", "Katolik", "Hindu", "Budha"];
$hobiList = ["Membaca", "Coding", "Traveling"];
$hobiTerpilih = explode(", ", $data['hobi'] ?? '');
?>

<h2>Edit Data Mahasiswa</h2>

<form action="/lab10_php_oop/mahasiswa/proses_update" method="POST">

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
        <?php foreach ($agamaList as $agama) : ?>
            <option value="<?= htmlspecialchars($agama) ?>"
                <?= $data['agama'] == $agama ? 'selected' : '' ?>>
                <?= htmlspecialchars($agama) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    Hobi:<br>
    <?php foreach ($hobiList as $hobi) : ?>
        <label>
            <input type="checkbox" name="hobi[]"
                   value="<?= htmlspecialchars($hobi) ?>"
                   <?= in_array($hobi, $hobiTerpilih) ? 'checked' : '' ?>>
            <?= htmlspecialchars($hobi) ?>
        </label>
    <?php endforeach; ?>
    <br><br>

    Alamat Lengkap:<br>
    <textarea name="alamat" rows="4" cols="30"><?= htmlspecialchars($data['alamat'] ?? '') ?></textarea>
    <br><br>

    <button type="submit">Update Data</button>
    <a href="/lab10_php_oop/mahasiswa/index">Kembali</a>

</form>

<?php
$stmt->close();
$koneksi->close();
?>
