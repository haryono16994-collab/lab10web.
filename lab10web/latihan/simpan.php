<?php
// Penerima POST dari form_input.php: menampilkan data dengan escaping HTML.
require_once __DIR__ . '/../class/Form.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !Form::verifyCsrf()) {
    http_response_code(400);
    exit("Permintaan tidak valid.");
}
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

$hobi = isset($_POST["hobi"]) && is_array($_POST["hobi"]) ? $_POST["hobi"] : [];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang dikirim</h2>
<ul>
    <li>Nama: <?= h($_POST["nama"] ?? "") ?></li>
    <li>Email: <?= h($_POST["email"] ?? "") ?></li>
    <li>Tanggal Lahir: <?= h($_POST["tgl_lahir"] ?? "") ?></li>
    <li>Jenis Kelamin: <?= h($_POST["jenis_kelamin"] ?? "") ?></li>
    <li>Agama: <?= h($_POST["agama"] ?? "") ?></li>
    <li>Hobi: <?= h(implode(", ", $hobi)) ?></li>
    <li>Alamat: <?= h($_POST["alamat"] ?? "") ?></li>
</ul>
<p>(Password diterima tetapi tidak ditampilkan.)</p>
<a href="form_input.php">Kembali</a>
</body>
</html>
