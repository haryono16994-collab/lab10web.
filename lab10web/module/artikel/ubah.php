<?php
defined("APP") or exit("Akses langsung tidak diizinkan.");
require_once __DIR__ . "/_form.php";

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
$artikel = $id ? $db->getArtikel($id) : null;

if (!$artikel) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    echo '<p><a href="' . e(BASE_URL) . '/artikel/index">Kembali</a></p>';
    return;
}

$values = [
    "judul" => $artikel["judul"], "kategori_id" => (string)$artikel["kategori_id"],
    "status" => $artikel["status"], "tag" => $artikel["tag"], "isi" => $artikel["isi"],
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Form::verifyCsrf()) {
        flash("Token keamanan tidak valid. Silakan coba lagi.", "error");
        redirect("artikel/ubah?id=" . $id);
    }
    [$data, $errors] = validateArtikel($_POST, $db);
    $values = $data;

    if (!$errors) {
        try {
            $db->updateArtikel($id, $data["judul"], (int)$data["kategori_id"],
                $data["status"], $data["tag"], $data["isi"]);
            flash("Artikel berhasil diperbarui.");
            redirect("artikel/index");
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            echo '<div class="flash error">Data gagal diperbarui.</div>';
        }
    }
}

echo "<h2>Ubah Artikel</h2>";
buildArtikelForm($db, "Perbarui", $values, $errors)->displayForm();
