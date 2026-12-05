
<?php
require_once __DIR__ . "/../../class/database.php";

// Membuat koneksi database
$db = new Database();
$koneksi = $db->getKoneksi();

// Mengambil data mahasiswa
$sql = "SELECT id, nama, email, tanggal_lahir,
        jenis_kelamin, agama, hobi, alamat, created_at
        FROM mahasiswa ORDER BY id DESC";

$result = $koneksi->query($sql);
?>

<h2>Daftar Data Mahasiswa</h2>

<a href="/lab10_php_oop/mahasiswa/tambah" class="btn btn-tambah">
    + Tambah Mahasiswa
</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Tanggal Lahir</th>
        <th>Jenis Kelamin</th>
        <th>Agama</th>
        <th>Hobi</th>
        <th>Alamat</th>
        <th>Tanggal Input</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) : ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['tanggal_lahir'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['jenis_kelamin'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['agama'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['hobi'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['alamat'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>

        <td>
            <a href="/lab10_php_oop/mahasiswa/ubah?id=<?= $row['id'] ?>">
                Edit
            </a>

            <a href="/lab10_php_oop/mahasiswa/hapus?id=<?= $row['id'] ?>"
               onclick="return confirm('Yakin ingin menghapus data ini?')">
                Hapus
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php
$koneksi->close();
?>
