<?php
// Latihan 3: uji koneksi dan operasi Database.
require_once __DIR__ . '/../class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.<br>";

    $email = "uji" . time() . "@example.com";
    echo $db->insertUser("O'Brien \"Uji\"", $email)
        ? "Insert berhasil (tanda kutip aman).<br>" : "Insert gagal.<br>";

    echo "<h3>Daftar user</h3><ul>";
    foreach ($db->getAllUsers() as $u) {
        echo "<li>" . htmlspecialchars($u["id"] . " - " . $u["nama"] . " - " . $u["email"]) . "</li>";
    }
    echo "</ul>";
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
}
