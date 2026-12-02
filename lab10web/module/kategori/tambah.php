<?php
defined("APP") or exit("Akses langsung tidak diizinkan.");

$values = ["nama" => ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Form::verifyCsrf()) {
        flash("Token keamanan tidak valid. Silakan coba lagi.", "error");
        redirect("kategori/tambah");
    }
    $nama = trim((string)($_POST["nama"] ?? ""));
    $values["nama"] = $nama;
    if ($nama === "") $errors["nama"] = "Nama kategori wajib diisi.";
    elseif (mb_strlen($nama) > 80) $errors["nama"] = "Maksimal 80 karakter.";

    if (!$errors) {
        try {
            $db->insertKategori($nama);
            flash("Kategori berhasil ditambahkan.");
            redirect("kategori/index");
        } catch (mysqli_sql_exception $ex) {
            $errors["nama"] = ($ex->getCode() === 1062) ? "Nama kategori sudah ada." : "Data gagal disimpan.";
            error_log($ex->getMessage());
        }
    }
}

$form = new Form("", "Simpan");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "maxlength" => 80]);
$form->setValues($values);
$form->setErrors($errors);
echo "<h2>Tambah Kategori</h2>";
$form->displayForm();
