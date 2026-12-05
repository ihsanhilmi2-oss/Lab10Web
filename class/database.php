
<?php
require_once __DIR__ . "/../config.php";

class Database
{
    private $koneksi;

    public function __construct()
    {
        $this->koneksi = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME
        );

        if ($this->koneksi->connect_error) {
            die("Koneksi database gagal: " .
                $this->koneksi->connect_error);
        }
    }

    public function getKoneksi()
    {
        return $this->koneksi;
    }
}
?>
