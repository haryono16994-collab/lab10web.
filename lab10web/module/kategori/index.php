<?php
defined("APP") or exit("Akses langsung tidak diizinkan.");
$rows = $db->getAllKategori();
$token = Form::csrfToken();
?>
<h2>Daftar Kategori</h2>
<p><a class="btn" href="<?= e(BASE_URL) ?>/kategori/tambah">Tambah Kategori</a></p>

<?php if (!$rows): ?>
    <p>Belum ada kategori.</p>
<?php else: ?>
<table class="data">
    <tr><th>No</th><th>Nama</th><th>Aksi</th></tr>
    <?php foreach ($rows as $i => $r): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($r["nama"]) ?></td>
        <td>
            <a class="btn" href="<?= e(BASE_URL) ?>/kategori/ubah?id=<?= (int)$r["id"] ?>">Ubah</a>
            <form class="inline-form" method="post" action="<?= e(BASE_URL) ?>/kategori/hapus"
                  onsubmit="return confirm('Hapus kategori ini? Artikel terkait menjadi tanpa kategori.')">
                <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                <button type="submit" class="danger">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
