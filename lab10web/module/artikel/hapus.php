<?php
defined("APP") or exit("Akses langsung tidak diizinkan.");

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !Form::verifyCsrf()) {
    flash("Permintaan hapus tidak valid.", "error");
    redirect("artikel/index");
}
$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
if ($id) {
    try {
        $db->deleteArtikel($id);
        flash("Artikel berhasil dihapus.");
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        flash("Artikel gagal dihapus.", "error");
    }
} else {
    flash("ID artikel tidak valid.", "error");
}
redirect("artikel/index");
