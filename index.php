
<?php
// Mengambil alamat halaman dari URL
$page = trim($_SERVER['PATH_INFO'] ?? '', '/');

// Halaman default
if ($page == '') {
    $page = 'mahasiswa/index';
}

// Daftar halaman yang diizinkan
$pages = [
    'mahasiswa/index' => 'module/mahasiswa/index.php',
    'mahasiswa/tambah' => 'module/mahasiswa/tambah.php',
    'mahasiswa/simpan' => 'module/mahasiswa/simpan.php',
    'mahasiswa/ubah' => 'module/mahasiswa/ubah.php',
    'mahasiswa/hapus' => 'module/mahasiswa/hapus.php',
    'mahasiswa/proses_update' => 'module/mahasiswa/proses_update.php'
];

// Menampilkan template
require_once __DIR__ . '/template/header.php';

// Memanggil halaman sesuai URL
if (array_key_exists($page, $pages)) {
    require __DIR__ . '/' . $pages[$page];
} else {
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

// Menampilkan footer
require_once __DIR__ . '/template/footer.php';
?>
