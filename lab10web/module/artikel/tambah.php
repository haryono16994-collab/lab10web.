<?php
defined("APP") or exit("Akses langsung tidak diizinkan.");
require_once __DIR__ . "/_form.php";

$values = ["judul" => "", "kategori_id" => "", "status" => "draft", "tag" => "", "isi" => ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Form::verifyCsrf()) {
        flash("Token keamanan tidak valid. Silakan coba lagi.", "error");
        redirect("artikel/tambah");
    }
    [$data, $errors] = validateArtikel($_POST, $db);
    $values = $data; // data input dipertahankan saat ada error

    if (!$errors) {
        try {
            $db->insertArtikel($data["judul"], (int)$data["kategori_id"],
                $data["status"], $data["tag"], $data["isi"]);
            flash("Artikel berhasil ditambahkan.");
            redirect("artikel/index");
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            echo '<div class="flash error">Data gagal disimpan.</div>';
        }
    }
}

echo "<h2>Tambah Artikel</h2>";
buildArtikelForm($db, "Simpan", $values, $errors)->displayForm();
