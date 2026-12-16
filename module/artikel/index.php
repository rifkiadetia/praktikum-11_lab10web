<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");

$flash = $_SESSION["flash"] ?? "";
unset($_SESSION["flash"]);

try {
    $db = new Database();
    $daftar = $db->getAllArtikel();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $daftar = [];
    $flash = "Gagal mengambil data artikel.";
}
?>
<h2>Daftar Artikel</h2>
<?php if ($flash): ?><p class="ok"><?= $h($flash) ?></p><?php endif; ?>
<?php if (Auth::check()): ?>
<a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
<?php endif; ?>
<br><br>
<table border="1">
    <tr><th>ID</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?></tr>
    <?php if (!$daftar): ?>
        <tr><td colspan="<?= Auth::check() ? 6 : 5 ?>">Belum ada artikel.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $a): ?>
    <tr>
        <td><?= (int)$a["id"] ?></td>
        <td><?= $h($a["judul"]) ?></td>
        <td><?= $h($a["kategori"]) ?></td>
        <td><?= $h($a["status"]) ?></td>
        <td><?= $h($a["tag"]) ?></td>
        <?php if (Auth::check()): ?>
        <td>
            <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
            <form method="post" action="<?= BASE_URL ?>/artikel/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>
