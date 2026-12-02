<?php
defined("APP") or exit("Akses langsung tidak diizinkan.");
$rows = $db->getAllArtikel();
$token = Form::csrfToken();
?>
<h2>Daftar Artikel</h2>
<p><a class="btn" href="<?= e(BASE_URL) ?>/artikel/tambah">Tambah Artikel</a></p>

<?php if (!$rows): ?>
    <p>Belum ada artikel.</p>
<?php else: ?>
<table class="data">
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
    <?php foreach ($rows as $i => $r): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($r["judul"]) ?></td>
        <td><?= e($r["kategori"] ?? "-") ?></td>
        <td><?= e($r["status"]) ?></td>
        <td><?= e($r["tag"]) ?></td>
        <td>
            <a class="btn" href="<?= e(BASE_URL) ?>/artikel/ubah?id=<?= (int)$r["id"] ?>">Ubah</a>
            <form class="inline-form" method="post" action="<?= e(BASE_URL) ?>/artikel/hapus"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                <button type="submit" class="danger">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
