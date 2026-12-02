<?php
defined("APP") or exit("Akses langsung tidak diizinkan.");

// Membangun form artikel (dipakai oleh tambah.php dan ubah.php).
function buildArtikelForm($db, $submitLabel, array $values, array $errors)
{
    $kategori = ["" => "-- Pilih kategori --"];
    foreach ($db->getAllKategori() as $k) $kategori[$k["id"]] = $k["nama"];

    $form = new Form("", $submitLabel);
    $form->addField("judul", "Judul", "text", [], ["required" => true, "maxlength" => 150]);
    $form->addField("kategori_id", "Kategori", "select", $kategori, ["required" => true]);
    $form->addField("status", "Status", "radio",
        ["draft" => "Draft", "publish" => "Publish"], ["required" => true, "default" => "draft"]);
    $form->addField("tag", "Tag", "text", [],
        ["placeholder" => "pisahkan dengan koma", "maxlength" => 100]);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

// Validasi server-side. Mengembalikan [data bersih, daftar error].
function validateArtikel(array $input, $db)
{
    $data = [
        "judul"       => trim((string)($input["judul"] ?? "")),
        "kategori_id" => trim((string)($input["kategori_id"] ?? "")),
        "status"      => (string)($input["status"] ?? ""),
        "tag"         => trim((string)($input["tag"] ?? "")),
        "isi"         => trim((string)($input["isi"] ?? "")),
    ];
    $errors = [];

    if ($data["judul"] === "") $errors["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($data["judul"]) > 150) $errors["judul"] = "Judul maksimal 150 karakter.";

    $ids = array_map("strval", array_column($db->getAllKategori(), "id"));
    if ($data["kategori_id"] === "" || !in_array($data["kategori_id"], $ids, true)) {
        $errors["kategori_id"] = "Pilih kategori yang valid.";
    }
    if (!in_array($data["status"], ["draft", "publish"], true)) {
        $errors["status"] = "Pilih status artikel.";
    }
    if (mb_strlen($data["tag"]) > 100) $errors["tag"] = "Tag maksimal 100 karakter.";
    if ($data["isi"] === "") $errors["isi"] = "Isi artikel wajib diisi.";

    return [$data, $errors];
}
