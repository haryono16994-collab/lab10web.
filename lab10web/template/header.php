<?php defined("APP") or exit("Akses langsung tidak diizinkan."); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? "Aplikasi Modular") ?> | Aplikasi Modular</title>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/style.css">
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if ($f = flash()): ?>
    <div class="flash <?= e($f["type"]) ?>"><?= e($f["message"]) ?></div>
<?php endif; ?>
