<?php
// Front controller: semua request masuk lewat file ini.
ob_start();
session_start();

define("APP", true);
define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/"));

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

/* ---------- Helper global ---------- */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function redirect($route)
{
    header("Location: " . BASE_URL . "/" . ltrim($route, "/"));
    exit;
}

function flash($message = null, $type = "success")
{
    if ($message !== null) {
        $_SESSION["flash"] = ["message" => $message, "type" => $type];
        return null;
    }
    $f = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $f;
}

/* ---------- Membaca path ---------- */
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {
    // Cadangan jika PATH_INFO tidak tersedia pada konfigurasi server.
    $uri = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
    if (BASE_URL !== "" && strpos($uri, BASE_URL) === 0) $uri = substr($uri, strlen(BASE_URL));
    $path = preg_replace("#^/index\.php#", "", $uri);
}
$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

/* ---------- Whitelist route ---------- */
// layout=false : halaman aksi (redirect), tidak memakai template.
$routes = [
    "artikel/index"   => ["file" => "module/artikel/index.php",   "layout" => true],
    "artikel/tambah"  => ["file" => "module/artikel/tambah.php",  "layout" => true],
    "artikel/ubah"    => ["file" => "module/artikel/ubah.php",    "layout" => true],
    "artikel/hapus"   => ["file" => "module/artikel/hapus.php",   "layout" => false],
    "kategori/index"  => ["file" => "module/kategori/index.php",  "layout" => true],
    "kategori/tambah" => ["file" => "module/kategori/tambah.php", "layout" => true],
    "kategori/ubah"   => ["file" => "module/kategori/ubah.php",   "layout" => true],
    "kategori/hapus"  => ["file" => "module/kategori/hapus.php",  "layout" => false],
];
$routeKey = $module . "/" . $page;
$route = $routes[$routeKey] ?? null;

/* ---------- Koneksi database ---------- */
$db = null;
$dbError = null;
if ($route !== null) {
    try {
        $db = new Database();
    } catch (RuntimeException $ex) {
        $dbError = $ex->getMessage();
    }
}

/* ---------- Render ---------- */
if ($route === null) {
    http_response_code(404);
    $pageTitle = "404";
    include __DIR__ . "/template/header.php";
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p><a href="' . e(BASE_URL) . '/artikel/index">Kembali ke daftar artikel</a></p>';
    include __DIR__ . "/template/footer.php";
} elseif ($dbError !== null) {
    http_response_code(500);
    $pageTitle = "Kesalahan";
    include __DIR__ . "/template/header.php";
    echo "<h2>Kesalahan</h2><p>" . e($dbError) . " Periksa config.php dan pastikan MySQL berjalan.</p>";
    include __DIR__ . "/template/footer.php";
} elseif ($route["layout"]) {
    $pageTitle = ucfirst($module) . " - " . ucfirst($page);
    include __DIR__ . "/template/header.php";
    require __DIR__ . "/" . $route["file"];
    include __DIR__ . "/template/footer.php";
} else {
    require __DIR__ . "/" . $route["file"];
}
ob_end_flush();
