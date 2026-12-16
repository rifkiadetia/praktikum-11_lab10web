<?php
// Akses dibatasi di router (index.php) lewat Auth::requireRole("admin").
// Dipanggil lagi di sini sebagai lapisan kedua (defense in depth).
Auth::requireRole("admin");
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");

try {
    $db = new Database();
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $users = [];
}
?>
<h2>Kelola Pengguna (Admin)</h2>
<table border="1">
    <tr><th>ID</th><th>Nama</th><th>Email</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= $h($u["nama"]) ?></td>
        <td><?= $h($u["email"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
