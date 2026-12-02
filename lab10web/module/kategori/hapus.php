<?php
defined("APP") or exit("Akses langsung tidak diizinkan.");

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !Form::verifyCsrf()) {
    flash("Permintaan hapus tidak valid.", "error");
    redirect("kategori/index");
}
$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
if ($id) {
    try {
        $db->deleteKategori($id);
        flash("Kategori berhasil dihapus.");
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        flash("Kategori gagal dihapus.", "error");
    }
} else {
    flash("ID kategori tidak valid.", "error");
}
redirect("kategori/index");
