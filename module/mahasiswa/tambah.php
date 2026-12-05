
<?php
require_once __DIR__ . "/../../class/Form.php";

$form = new Form("/lab10_php_oop/mahasiswa/simpan", "Simpan Data");

$form->addField("nama", "Nama Lengkap", "text");
$form->addField("email", "Email", "email");
$form->addField("pass", "Password", "password");
$form->addField("tanggal_lahir", "Tanggal Lahir", "date");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Coding" => "Coding",
    "Traveling" => "Traveling",
    "Olahraga" => "Olahraga"
]);
$form->addField("alamat", "Alamat", "textarea");

echo "<h2>Tambah Data Mahasiswa</h2>";
$form->displayForm();
?>
