<?php
defined("APP") or exit("Akses langsung tidak diizinkan.");

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
$kategori = $id ? $db->getKategori($id) : null;

if (!$kategori) {
    http_response_code(404);
    echo "<h2>404 - Kategori tidak ditemukan</h2>";
    echo '<p><a href="' . e(BASE_URL) . '/kategori/index">Kembali</a></p>';
    return;
}

$values = ["nama" => $kategori["nama"]];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Form::verifyCsrf()) {
        flash("Token keamanan tidak valid. Silakan coba lagi.", "error");
        redirect("kategori/ubah?id=" . $id);
    }
    $nama = trim((string)($_POST["nama"] ?? ""));
    $values["nama"] = $nama;
    if ($nama === "") $errors["nama"] = "Nama kategori wajib diisi.";
    elseif (mb_strlen($nama) > 80) $errors["nama"] = "Maksimal 80 karakter.";

    if (!$errors) {
        try {
            $db->updateKategori($id, $nama);
            flash("Kategori berhasil diperbarui.");
            redirect("kategori/index");
        } catch (mysqli_sql_exception $ex) {
            $errors["nama"] = ($ex->getCode() === 1062) ? "Nama kategori sudah ada." : "Data gagal diperbarui.";
            error_log($ex->getMessage());
        }
    }
}

$form = new Form("", "Perbarui");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "maxlength" => 80]);
$form->setValues($values);
$form->setErrors($errors);
echo "<h2>Ubah Kategori</h2>";
$form->displayForm();
