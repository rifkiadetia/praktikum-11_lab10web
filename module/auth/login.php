<?php
// Sudah login? langsung ke dashboard
if (Auth::check()) {
    header("Location: " . BASE_URL . "/dashboard/index");
    exit;
}

$pesan = "";
$values = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $values = ["email" => $email];

    try {
        $db   = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);   // cegah session fixation
            $_SESSION["user"] = [          // jangan simpan password/hash
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"],
            ];
            header("Location: " . BASE_URL . "/dashboard/index");
            exit;
        }
        // pesan umum: tidak membocorkan apakah email terdaftar
        $pesan = "Email atau password tidak sesuai.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}

$form = new Form("", "Login");
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("password", "Password", "password", [], ["required" => true]);
if ($values) $form->setValues($values);
?>
<h2>Login</h2>
<?php if ($pesan): ?>
<p class="err"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/auth/register">Belum punya akun? Registrasi</a></p>
