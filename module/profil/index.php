<?php $user = Auth::user(); $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); ?>
<h2>Profil Saya</h2>
<table border="1">
    <tr><th>Nama</th><td><?= $h($user["nama"]) ?></td></tr>
    <tr><th>Email</th><td><?= $h($user["email"]) ?></td></tr>
    <tr><th>Role</th><td><?= $h($user["role"]) ?></td></tr>
</table>
